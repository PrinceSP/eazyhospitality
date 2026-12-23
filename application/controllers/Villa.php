<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Villa Controller — Anagata Villa Tanah Lot
 *
 * Dedicated controller separated from hotel (Cek) for the exclusive 1-unit
 * Anagata Villa Tanah Lot booking workflow using booking_villa/* APIs.
 */
class Villa extends MY_Controller
{
    /** Minimum lead time before check-in (H+3 days) */
    private const MIN_LEAD_DAYS = 3;

    /** Maximum adult guests included in base villa rate before surcharge */
    private const BASE_ADULT_CAPACITY = 7;

    /** Surcharge per extra adult (>7) per night in IDR */
    private const EXTRA_ADULT_SURCHARGE = 100000;

    /** Amenities charge per night when free_night > 0 in IDR */
    private const FREE_NIGHT_AMENITIES_RATE = 500000;

    /** Default Bali timezone for hospitality date calculations */
    private const BALI_TIMEZONE = 'Asia/Makassar';

    public function __construct()
    {
        parent::__construct();
        $this->guard_villa_available();
    }

    /**
     * Anagata Villa Tanah Lot landing page with availability calendar and search box.
     */
    public function index()
    {
        $minStartDate = $this->get_min_checkin_date();
        $defaultEndDate = $this->add_days($minStartDate, 1);

        $lockedDates = $this->fetch_locked_dates();
        $savedSearch = $this->session->userdata('villa_search_params');

        $startDate = (is_array($savedSearch) && !empty($savedSearch['start_date']) && $savedSearch['start_date'] >= $minStartDate)
            ? $savedSearch['start_date']
            : $minStartDate;
        $endDate = (is_array($savedSearch) && !empty($savedSearch['end_date']) && $savedSearch['end_date'] > $startDate)
            ? $savedSearch['end_date']
            : $this->add_days($startDate, 1);

        $data['villa'] = $this->get_villa_metadata();
        $data['locked_dates'] = $lockedDates;
        $data['min_checkin_date'] = $minStartDate;
        $data['default_start_date'] = $startDate;
        $data['default_end_date'] = $endDate;
        $data['default_adult'] = is_array($savedSearch) ? max(1, (int) ($savedSearch['adult'] ?? 4)) : 4;
        $data['default_children'] = is_array($savedSearch) ? max(0, (int) ($savedSearch['children'] ?? 0)) : 0;
        $data['base_adult_capacity'] = self::BASE_ADULT_CAPACITY;
        $data['extra_adult_surcharge'] = self::EXTRA_ADULT_SURCHARGE;
        $data['flash_error'] = $this->session->flashdata('villa_error');

        $data['css'] = $this->get_villa_css_tag();
        $data['js'] = $this->get_villa_js_tags(true);

        $this->render_view('villa/index', $data);
    }

    /**
     * Check availability for the 1-unit Anagata Villa Tanah Lot via booking_villa/get_room.
     */
    public function availability()
    {
        $input = $this->input->post();
        if (empty($input)) {
            $input = $this->input->get();
        }
        if (empty($input)) {
            $saved = $this->session->userdata('villa_search_params');
            if (is_array($saved) && !empty($saved['start_date'])) {
                $input = $saved;
            }
        }

        $minStartDate = $this->get_min_checkin_date();
        $startDate = trim((string) ($input['start_date'] ?? $minStartDate));
        $endDate = trim((string) ($input['end_date'] ?? $this->add_days($startDate, 1)));
        $adult = max(1, min(15, (int) ($input['adult'] ?? 4)));
        $children = max(0, min(10, (int) ($input['children'] ?? 0)));

        $searchParams = [
            'start_date' => $startDate,
            'end_date'   => $endDate,
            'adult'      => $adult,
            'children'   => $children,
            'room_count' => 1, // Fixed to 1 unit (exclusive single villa)
        ];

        $this->session->set_userdata('villa_search_params', $searchParams);

        // Gate: require login just like Cek::room()
        if (!$this->get_auth_token()) {
            $this->session->set_userdata('previous_page', base_url('villa/availability'));
            $data['content'] = $this->load->view('unauthorized', [], true);
            $this->load->view('withoutfoothead', $data);
            return;
        }

        $lockedDates = $this->fetch_locked_dates();
        $validationError = $this->validate_stay_dates($startDate, $endDate, $lockedDates);

        $villaUnits = [];
        $apiError = null;

        if ($validationError === null) {
            $params = [
                'start_date' => $startDate,
                'end_date'   => $endDate,
                'guest'      => $adult,
                'room_count' => 1,
            ];

            try {
                $roomResponse = $this->apiclient->get('booking_villa/get_room', $params);
                if ($this->is_api_failure($roomResponse)) {
                    $apiError = $this->extract_api_error($roomResponse);
                } else {
                    $rawData = $roomResponse->data ?? [];
                    if (is_object($rawData)) {
                        $villaUnits = [$rawData];
                    } elseif (is_array($rawData)) {
                        $villaUnits = array_values(array_filter($rawData, 'is_object'));
                    }
                }
            } catch (Exception $e) {
                log_message('error', 'Villa get_room exception: ' . $e->getMessage());
                $apiError = 'Unable to connect to the villa booking service. Please try again later.';
            }
        }

        // Persist the primary available villa unit in session for Step 1 checkout
        if (!empty($villaUnits)) {
            $this->session->set_userdata('villa_room_data', $villaUnits[0]);
        } else {
            $this->session->unset_userdata('villa_room_data');
        }

        $data['villa'] = $this->get_villa_metadata();
        $data['search_params'] = $searchParams;
        $data['nights'] = $this->calculate_booking_duration($startDate, $endDate, 1);
        $data['locked_dates'] = $lockedDates;
        $data['min_checkin_date'] = $minStartDate;
        $data['villa_units'] = $villaUnits;
        $data['validation_error'] = $validationError;
        $data['api_error'] = $apiError;
        $data['base_adult_capacity'] = self::BASE_ADULT_CAPACITY;
        $data['extra_adult_surcharge'] = self::EXTRA_ADULT_SURCHARGE;

        $data['css'] = $this->get_villa_css_tag();
        $data['js'] = $this->get_villa_js_tags(false);

        $this->render_view('villa/availability', $data);
    }

    /**
     * Step 1: Fill in details, special requests, membership free nights, and villa add-ons.
     */
    public function checkout()
    {
        if (!$this->get_auth_token()) {
            $this->session->set_userdata('previous_page', base_url('villa/checkout'));
            redirect(base_url('login'));
            return;
        }

        $searchParams = $this->session->userdata('villa_search_params');
        if (!is_array($searchParams) || empty($searchParams['start_date']) || empty($searchParams['end_date'])) {
            $this->session->set_flashdata('villa_error', 'Please select your check-in and check-out dates first.');
            redirect(base_url('villa'));
            return;
        }

        $lockedDates = $this->fetch_locked_dates();
        $validationError = $this->validate_stay_dates($searchParams['start_date'], $searchParams['end_date'], $lockedDates);
        if ($validationError !== null) {
            $this->session->set_flashdata('villa_error', $validationError);
            redirect(base_url('villa'));
            return;
        }

        $nights = $this->calculate_booking_duration($searchParams['start_date'], $searchParams['end_date'], 1);

        // Ensure room data is loaded (re-fetch if missing in session)
        $roomData = $this->session->userdata('villa_room_data');
        if (!is_object($roomData)) {
            $roomResponse = $this->apiclient->get('booking_villa/get_room', [
                'start_date' => $searchParams['start_date'],
                'end_date'   => $searchParams['end_date'],
                'guest'      => (int) ($searchParams['adult'] ?? 4),
                'room_count' => 1,
            ]);
            $rawData = $roomResponse->data ?? [];
            if (is_object($rawData)) {
                $roomData = $rawData;
            } elseif (is_array($rawData) && !empty($rawData) && is_object($rawData[0])) {
                $roomData = $rawData[0];
            }
            if (is_object($roomData)) {
                $this->session->set_userdata('villa_room_data', $roomData);
            }
        }

        // Fetch profile and membership free nights
        $profileResponse = $this->apiclient->get('users/profile');
        $profile = (is_object($profileResponse) && isset($profileResponse->data) && is_object($profileResponse->data))
            ? $profileResponse->data
            : (object) [];
        $freeNightRemaining = $this->resolve_villa_free_nights($profileResponse, $roomData);

        // Preserve previously entered values if user navigated back from Review Order
        $savedDetails = $this->session->userdata('villa_booking_details');
        if (!is_array($savedDetails)) {
            $savedDetails = [];
        }

        $initialFreeNight = min($freeNightRemaining, $nights, max(0, (int) ($savedDetails['free_night'] ?? 0)));
        $initialBreakfast = max(0, (int) ($savedDetails['breakfast'] ?? 0));
        $initialExtraBed = max(0, (int) ($savedDetails['extra_bed'] ?? 0));
        $initialAvanza = max(0, (int) ($savedDetails['airport_transfer_avanza'] ?? 0));
        $initialHiace = max(0, (int) ($savedDetails['airport_transfer_hiace'] ?? 0));

        // Fetch initial authoritative price breakdown from booking_villa/display_price
        $priceParams = [
            'start_date'              => $searchParams['start_date'],
            'end_date'                => $searchParams['end_date'],
            'adult'                   => (int) ($searchParams['adult'] ?? 4),
            'free_night'              => $initialFreeNight,
            'breakfast'               => $initialBreakfast,
            'extra_bed'               => $initialExtraBed,
            'airport_transfer_avanza' => $initialAvanza,
            'airport_transfer_hiace'  => $initialHiace,
        ];

        $priceResponse = $this->apiclient->get('booking_villa/display_price', $priceParams);
        $priceError = null;
        $priceData = null;

        if ($this->is_api_failure($priceResponse)) {
            $priceError = $this->extract_api_error($priceResponse);
        } else {
            $priceData = $this->normalize_price_response($priceResponse, $nights);
        }

        $data['villa'] = $this->get_villa_metadata();
        $data['search_params'] = $searchParams;
        $data['room_data'] = $roomData;
        $data['profile'] = $profile;
        $data['nights'] = $nights;
        $data['free_night_remaining'] = $freeNightRemaining;
        $data['max_free_night'] = min($freeNightRemaining, $nights);
        $data['saved_details'] = $savedDetails;
        $data['price_data'] = $priceData;
        $data['price_error'] = $priceError;
        $data['addons_catalog'] = $this->get_villa_addons_catalog();
        $data['base_adult_capacity'] = self::BASE_ADULT_CAPACITY;
        $data['extra_adult_surcharge'] = self::EXTRA_ADULT_SURCHARGE;
        $data['free_night_amenities_rate'] = self::FREE_NIGHT_AMENITIES_RATE;
        $data['flash_error'] = $this->session->flashdata('villa_error');

        $data['css'] = $this->get_villa_css_tag();
        $data['js'] = $this->get_villa_js_tags(false);

        $this->render_view('villa/fill_in_details', $data);
    }

    /**
     * AJAX JSON endpoint: proxies live add-on & free-night updates to booking_villa/display_price.
     */
    public function price_preview()
    {
        if (!$this->get_auth_token()) {
            $this->json_response(['status' => false, 'message' => 'Unauthorized'], 401);
            return;
        }

        $searchParams = $this->session->userdata('villa_search_params');
        $startDate = trim((string) ($this->input->get('start_date') ?: ($searchParams['start_date'] ?? '')));
        $endDate = trim((string) ($this->input->get('end_date') ?: ($searchParams['end_date'] ?? '')));
        $adult = max(1, min(15, (int) ($this->input->get('adult') ?: ($searchParams['adult'] ?? 4))));

        if ($startDate === '' || $endDate === '') {
            $this->json_response(['status' => false, 'message' => 'Missing stay dates'], 400);
            return;
        }

        $nights = $this->calculate_booking_duration($startDate, $endDate, 1);

        $params = [
            'start_date'              => $startDate,
            'end_date'                => $endDate,
            'adult'                   => $adult,
            'free_night'              => max(0, min($nights, (int) $this->input->get('free_night'))),
            'breakfast'               => max(0, min(50, (int) $this->input->get('breakfast'))),
            'extra_bed'               => max(0, min(10, (int) $this->input->get('extra_bed'))),
            'airport_transfer_avanza' => max(0, min(10, (int) $this->input->get('airport_transfer_avanza'))),
            'airport_transfer_hiace'  => max(0, min(10, (int) $this->input->get('airport_transfer_hiace'))),
        ];

        try {
            $response = $this->apiclient->get('booking_villa/display_price', $params);
            if ($this->is_api_failure($response)) {
                $this->json_response([
                    'status'  => false,
                    'message' => $this->extract_api_error($response),
                ], 200);
                return;
            }

            $normalized = $this->normalize_price_response($response, $nights);
            $this->json_response([
                'status' => true,
                'data'   => $normalized,
            ], 200);
        } catch (Exception $e) {
            log_message('error', 'Villa price_preview exception: ' . $e->getMessage());
            $this->json_response([
                'status'  => false,
                'message' => 'Unable to refresh price right now.',
            ], 500);
        }
    }

    /**
     * Step 2: Review Order with authoritative pricing from booking_villa/display_price.
     */
    public function review()
    {
        if (!$this->get_auth_token()) {
            redirect(base_url('login'));
            return;
        }

        $searchParams = $this->session->userdata('villa_search_params');
        if (!is_array($searchParams) || empty($searchParams['start_date']) || empty($searchParams['end_date'])) {
            redirect(base_url('villa'));
            return;
        }

        $nights = $this->calculate_booking_duration($searchParams['start_date'], $searchParams['end_date'], 1);
        $roomData = $this->session->userdata('villa_room_data');

        $profileResponse = $this->apiclient->get('users/profile');
        $profile = (is_object($profileResponse) && isset($profileResponse->data) && is_object($profileResponse->data))
            ? $profileResponse->data
            : (object) [];
        $freeNightRemaining = $this->resolve_villa_free_nights($profileResponse, $roomData);

        if (strtoupper((string) $this->input->method(true)) === 'POST') {
            $post = $this->input->post();

            $bookfor = ((int) ($post['bookfor'] ?? 1) === 2) ? 2 : 1;
            $freeNight = max(0, min($freeNightRemaining, $nights, (int) ($post['free_night'] ?? 0)));
            $breakfast = max(0, min(50, (int) ($post['breakfast'] ?? 0)));
            $extraBed = max(0, min(10, (int) ($post['extra_bed'] ?? 0)));
            $avanza = max(0, min(10, (int) ($post['airport_transfer_avanza'] ?? 0)));
            $hiace = max(0, min(10, (int) ($post['airport_transfer_hiace'] ?? 0)));

            $hasTransfer = ($avanza > 0 || $hiace > 0);
            $flightNumber = $hasTransfer ? trim((string) ($post['flight_number'] ?? '')) : '';
            $pickupDate = $hasTransfer ? trim((string) ($post['pickup_date'] ?? $searchParams['start_date'])) : '';
            $pickupTime = $hasTransfer ? trim((string) ($post['pickup_time'] ?? '14:00')) : '';

            $checkin = trim((string) ($post['checkin'] ?? '14:00'));
            $checkout = trim((string) ($post['checkout'] ?? '12:00'));
            if (!preg_match('/^\d{2}:\d{2}$/', $checkin)) {
                $checkin = '14:00';
            }
            if (!preg_match('/^\d{2}:\d{2}$/', $checkout)) {
                $checkout = '12:00';
            }

            $details = [
                'bookfor'                 => $bookfor,
                'customer_name_guest'     => trim((string) ($post['customer_name_guest'] ?? '')),
                'id_ktp_guest'            => trim((string) ($post['id_ktp_guest'] ?? '')),
                'email_guest'             => trim((string) ($post['email_guest'] ?? '')),
                'phone_guest'             => trim((string) ($post['phone_guest'] ?? '')),
                'free_night'              => $freeNight,
                'breakfast'               => $breakfast,
                'extra_bed'               => $extraBed,
                'airport_transfer_avanza' => $avanza,
                'airport_transfer_hiace'  => $hiace,
                'flight_number'           => $flightNumber,
                'pickup_date'             => $pickupDate,
                'pickup_time'             => $pickupTime,
                'checkin'                 => $checkin,
                'checkout'                => $checkout,
                'notes'                   => trim((string) ($post['notes'] ?? '')),
                'special_requests'        => [
                    'early_checkin' => !empty($post['early_checkin']),
                    'late_checkout' => !empty($post['late_checkout']),
                    'honeymoon'     => !empty($post['honeymoon']),
                    'birthday'      => !empty($post['birthday']),
                ],
            ];

            // Validate alternate guest required fields when booking for another person
            if ($bookfor === 2 && ($details['customer_name_guest'] === '' || $details['email_guest'] === '' || $details['phone_guest'] === '')) {
                $this->session->set_userdata('villa_booking_details', $details);
                $this->session->set_flashdata('villa_error', 'Please complete guest name, email, and phone number when booking for another person.');
                redirect(base_url('villa/checkout'));
                return;
            }

            $this->session->set_userdata('villa_booking_details', $details);
        } else {
            $details = $this->session->userdata('villa_booking_details');
            if (!is_array($details)) {
                redirect(base_url('villa/checkout'));
                return;
            }
        }

        // Fetch authoritative price breakdown from booking_villa/display_price
        $priceParams = [
            'start_date'              => $searchParams['start_date'],
            'end_date'                => $searchParams['end_date'],
            'adult'                   => (int) ($searchParams['adult'] ?? 4),
            'free_night'              => (int) ($details['free_night'] ?? 0),
            'breakfast'               => (int) ($details['breakfast'] ?? 0),
            'extra_bed'               => (int) ($details['extra_bed'] ?? 0),
            'airport_transfer_avanza' => (int) ($details['airport_transfer_avanza'] ?? 0),
            'airport_transfer_hiace'  => (int) ($details['airport_transfer_hiace'] ?? 0),
        ];

        $priceResponse = $this->apiclient->get('booking_villa/display_price', $priceParams);
        $priceError = null;
        $priceData = null;

        if ($this->is_api_failure($priceResponse)) {
            $priceError = $this->extract_api_error($priceResponse);
        } else {
            $priceData = $this->normalize_price_response($priceResponse, $nights);
            $this->session->set_userdata('villa_payment_data', [
                'villa'         => $this->get_villa_metadata(),
                'room_data'     => $roomData,
                'search_params' => $searchParams,
                'details'       => $details,
                'price_data'    => $priceData,
                'nights'        => $nights,
            ]);
        }

        $data['villa'] = $this->get_villa_metadata();
        $data['search_params'] = $searchParams;
        $data['room_data'] = $roomData;
        $data['details'] = $details;
        $data['profile'] = $profile;
        $data['nights'] = $nights;
        $data['price_data'] = $priceData;
        $data['price_error'] = $priceError;
        $data['addons_catalog'] = $this->get_villa_addons_catalog();
        $data['base_adult_capacity'] = self::BASE_ADULT_CAPACITY;

        $data['css'] = $this->get_villa_css_tag();
        $data['js'] = $this->get_villa_js_tags(false);

        $this->render_view('villa/review_order', $data);
    }

    /**
     * Booking detail & voucher page for a specific Anagata Villa reservation.
     *
     * @param string|null $id
     * @param string      $status
     */
    public function booking_details($id = null, $status = '')
    {
        if (!$this->get_auth_token()) {
            redirect(base_url('login'));
            return;
        }

        $bookingId = trim((string) ($id ?? $this->uri->segment(3) ?? ''));
        if ($bookingId === '') {
            redirect(base_url('mybooking?tab=villa'));
            return;
        }

        $bookingStatus = trim((string) ($status !== '' ? $status : ($this->uri->segment(4) ?? '')));

        $booking = null;
        $apiError = null;

        try {
            $response = $this->apiclient->get('booking_villa/' . rawurlencode($bookingId) . '/detail');
            if ($this->is_api_failure($response)) {
                $apiError = $this->extract_api_error($response);
            } else {
                $booking = is_object($response->data ?? null) ? $response->data : (is_object($response) ? $response : null);
            }
        } catch (Exception $e) {
            log_message('error', 'Villa booking detail exception: ' . $e->getMessage());
            $apiError = 'Unable to load villa booking details right now. Please try again later.';
        }

        $data['villa'] = $this->get_villa_metadata();
        $data['booking_id'] = $bookingId;
        $data['status'] = $bookingStatus;
        $data['booking'] = $booking;
        $data['is_pending'] = is_object($booking)
            ? $this->is_villa_booking_pending($booking)
            : (strcasecmp($bookingStatus, 'Open') === 0 || strcasecmp($bookingStatus, 'Pending') === 0);
        $data['api_error'] = $apiError;

        $data['css'] = $this->get_villa_css_tag();
        $data['js'] = '';

        $this->render_view('villa/booking_details', $data);
    }

    /**
     * Fetch locked dates array (YYYY-MM-DD[]) from booking_villa/calendar.
     *
     * @return array<int, string>
     */
    private function fetch_locked_dates(): array
    {
        try {
            $response = $this->apiclient->get('booking_villa/calendar');
            $raw = [];
            if (is_object($response)) {
                if (isset($response->booking) && is_array($response->booking)) {
                    $raw = $response->booking;
                } elseif (isset($response->data) && is_array($response->data)) {
                    $raw = $response->data;
                } elseif (isset($response->data) && is_object($response->data) && isset($response->data->booking) && is_array($response->data->booking)) {
                    $raw = $response->data->booking;
                }
            }

            $dates = [];
            foreach ($raw as $entry) {
                $dateStr = is_string($entry)
                    ? trim($entry)
                    : (is_object($entry) ? trim((string) ($entry->date ?? $entry->booking_date ?? '')) : '');
                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateStr)) {
                    $dates[$dateStr] = true;
                }
            }

            $result = array_keys($dates);
            sort($result);
            return $result;
        } catch (Exception $e) {
            log_message('error', 'Villa calendar fetch exception: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Validate check-in/check-out rules: YYYY-MM-DD format, H+3 lead time, end > start, no locked-date overlap.
     *
     * @param string             $startDate
     * @param string             $endDate
     * @param array<int, string> $lockedDates
     * @return string|null
     */
    private function validate_stay_dates(string $startDate, string $endDate, array $lockedDates): ?string
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate)) {
            return 'Please select valid check-in and check-out dates (YYYY-MM-DD).';
        }

        $minDate = $this->get_min_checkin_date();
        if ($startDate < $minDate) {
            return 'Check-in date must be at least 3 days in advance (earliest available check-in: ' . $minDate . ').';
        }

        if ($endDate <= $startDate) {
            return 'Check-out date must be after the check-in date (minimum 1 night stay).';
        }

        if (!empty($lockedDates)) {
            $lockedMap = array_flip($lockedDates);
            try {
                $cursor = new DateTime($startDate, new DateTimeZone(self::BALI_TIMEZONE));
                $end = new DateTime($endDate, new DateTimeZone(self::BALI_TIMEZONE));
                $conflicts = [];
                while ($cursor < $end) {
                    $dayStr = $cursor->format('Y-m-d');
                    if (isset($lockedMap[$dayStr])) {
                        $conflicts[] = $dayStr;
                    }
                    $cursor->modify('+1 day');
                }
                if (!empty($conflicts)) {
                    return 'Selected dates include unavailable/booked date(s): ' . implode(', ', $conflicts) . '. Please choose different dates.';
                }
            } catch (Exception $e) {
                return 'Invalid stay date range selected.';
            }
        }

        return null;
    }

    /**
     * Get earliest allowed check-in date (H+3 in Bali timezone).
     */
    private function get_min_checkin_date(): string
    {
        $now = new DateTime('today', new DateTimeZone(self::BALI_TIMEZONE));
        $now->modify('+' . self::MIN_LEAD_DAYS . ' days');
        return $now->format('Y-m-d');
    }

    /**
     * Add days to a YYYY-MM-DD string safely.
     */
    private function add_days(string $dateStr, int $days): string
    {
        try {
            $dt = new DateTime($dateStr, new DateTimeZone(self::BALI_TIMEZONE));
            $dt->modify(($days >= 0 ? '+' : '') . $days . ' days');
            return $dt->format('Y-m-d');
        } catch (Exception $e) {
            return date('Y-m-d', strtotime('+' . (self::MIN_LEAD_DAYS + max(1, $days)) . ' days'));
        }
    }

    /**
     * Detect error responses across boolean false and numeric 0 status conventions.
     *
     * @param mixed $response
     * @return bool
     */
    private function is_api_failure($response): bool
    {
        if (!is_object($response)) {
            return true;
        }
        if (isset($response->status) && ($response->status === false || $response->status === 0 || $response->status === '0')) {
            return true;
        }
        return false;
    }

    /**
     * Normalize varied booking_villa/display_price response structures into a consistent object.
     *
     * @param mixed $response
     * @param int   $fallbackNights
     * @return object
     */
    private function normalize_price_response($response, int $fallbackNights): object
    {
        $d = (is_object($response) && isset($response->data) && is_object($response->data))
            ? $response->data
            : (is_object($response) ? $response : (object) []);

        $additionalCharges = [];
        if (isset($d->additional_charge) && is_array($d->additional_charge)) {
            foreach ($d->additional_charge as $item) {
                if (is_object($item)) {
                    $additionalCharges[] = (object) [
                        'display' => (string) ($item->display ?? $item->name ?? 'Add-on'),
                        'price'   => (float) ($item->price ?? $item->total ?? 0),
                    ];
                }
            }
        } else {
            // Map individual add-on price fields if backend returns flat keys instead of additional_charge[]
            $flatAddonKeys = [
                'breakfast'               => 'Breakfast',
                'extra_bed'               => 'Extra Double Bed',
                'airport_transfer_avanza' => 'Airport Transfer (Avanza / Xpander)',
                'airport_transfer_hiace'  => 'Airport Transfer (Toyota Hiace)',
            ];
            foreach ($flatAddonKeys as $key => $label) {
                $val = (float) ($d->{$key} ?? ($d->{$key . '_price'} ?? 0));
                if ($val > 0) {
                    $additionalCharges[] = (object) [
                        'display' => $label,
                        'price'   => $val,
                    ];
                }
            }
        }

        $extraGuestCharge = (float) (
            $d->extra_guest_charge
            ?? $d->guest_surcharge
            ?? $d->adult_surcharge
            ?? $d->extra_adult_charge
            ?? $d->surcharge
            ?? 0
        );

        return (object) [
            'night'              => max(1, (int) ($d->night ?? $d->nights ?? $fallbackNights)),
            'price'              => (float) ($d->price ?? $d->room_price ?? $d->villa_price ?? 0),
            'base_price'         => (float) ($d->base_price ?? 0),
            'high_season_price'  => (float) ($d->high_season_price ?? $d->high_season ?? 0),
            'deposit_charge'     => (float) ($d->deposit_charge ?? 0),
            'amenities_charge'   => (float) ($d->amenities_charge ?? 0),
            'extra_guest_charge' => $extraGuestCharge,
            'service_charge'     => (float) ($d->service_charge ?? $d->platform_fee ?? 0),
            'additional_charge'  => $additionalCharges,
            'total'              => (float) ($d->total ?? $d->grand_total ?? 0),
            'raw'                => $d,
        ];
    }

    /**
     * Resolve available membership free nights applicable to Anagata Villa safely.
     *
     * @param mixed $profileResponse
     * @param mixed $roomData
     * @return int
     */
    private function resolve_villa_free_nights($profileResponse, $roomData = null): int
    {
        if (!is_object($profileResponse)) {
            return 0;
        }

        // 1. Direct villa-specific quota keys if provided by backend
        foreach (['free_lot_remaining_villa', 'villa_free_lot_remaining', 'free_night_villa'] as $key) {
            if (isset($profileResponse->{$key}) && is_numeric($profileResponse->{$key})) {
                return max(0, (int) $profileResponse->{$key});
            }
        }

        $remainingArr = $profileResponse->free_lot_remaining ?? $this->session->userdata('free_lot_remaining');
        if (!is_array($remainingArr)) {
            return 0;
        }

        // 2. Match explicit villa project ID if returned by get_room
        $villaProjectId = is_object($roomData) ? ($roomData->id_project ?? $roomData->project_id ?? null) : null;
        if ($villaProjectId !== null) {
            foreach ($remainingArr as $entry) {
                if (is_array($entry) && count($entry) >= 2 && (string) $entry[0] === (string) $villaProjectId) {
                    return max(0, (int) $entry[1]);
                }
            }
        }

        // 3. Check for any non-hotel project entry (hotel IDs are 4, 5, 7)
        $hotelIds = ['4', '5', '7'];
        foreach ($remainingArr as $entry) {
            if (is_array($entry) && count($entry) >= 2 && !in_array((string) $entry[0], $hotelIds, true)) {
                return max(0, (int) $entry[1]);
            }
        }

        // 4. Fallback: sum total remaining membership free nights if shared pool is allowed
        $totalRemaining = 0;
        foreach ($remainingArr as $entry) {
            if (is_array($entry) && count($entry) >= 2) {
                $totalRemaining += max(0, (int) $entry[1]);
            }
        }

        return $totalRemaining;
    }

    /**
     * Metadata & real gallery photos for Anagata Villa Tanah Lot (merged with booking/get_project id=8).
     *
     * @return array<string, mixed>
     */
    private function get_villa_metadata(): array
    {
        $apiImg = (string) $this->config->item('api_img');
        $coverImage = $apiImg !== '' ? $apiImg . 'Villa_1.jpg' : base_url('asset/img/villa.webp');
        $gallery = [];

        try {
            $projectResponse = $this->apiclient->get('booking/get_project', [], 300);
            $projects = (is_object($projectResponse) && isset($projectResponse->data) && is_array($projectResponse->data))
                ? $projectResponse->data
                : [];
            foreach ($projects as $proj) {
                if (!is_object($proj)) {
                    continue;
                }
                if ((string) ($proj->id ?? '') === '8' || stripos((string) ($proj->name ?? ''), 'villa') !== false) {
                    if (isset($proj->cover_web) && is_array($proj->cover_web) && !empty($proj->cover_web[0])) {
                        $coverImage = trim((string) $proj->cover_web[0]);
                    }
                    if (isset($proj->detail_web) && is_array($proj->detail_web)) {
                        foreach ($proj->detail_web as $imgUrl) {
                            $cleanUrl = is_string($imgUrl) ? trim($imgUrl) : '';
                            if ($cleanUrl !== '' && preg_match('#^https?://#i', $cleanUrl)) {
                                $gallery[] = $cleanUrl;
                            }
                        }
                    }
                    break;
                }
            }
        } catch (Exception $e) {
            log_message('error', 'Villa metadata project lookup exception: ' . $e->getMessage());
        }

        if (empty($gallery)) {
            $gallery = [$coverImage];
        }

        return [
            'name'        => 'Anagata Villa Tanah Lot',
            'subtitle'    => 'Exclusive 3-Bedroom Private Pool Villa • Tanah Lot, Bali',
            'address'     => 'Kawasan Tanah Lot, Tabanan, Bali, Indonesia',
            'maps_url'    => 'https://maps.google.com/?q=-8.621213,115.086807',
            'cover_image' => $coverImage,
            'gallery'     => array_values(array_unique($gallery)),
            'description' => 'Experience tranquil Balinese luxury at Anagata Villa Tanah Lot — an exclusive single-unit 3-bedroom private sanctuary near the iconic Tanah Lot coastline. Thoughtfully designed for families, retreats, and private celebrations, the villa comfortably welcomes up to 7 adult guests in its base rate with private swimming pool, modern living and dining pavilions, fully equipped kitchenette, and attentive villa hospitality.',
            'area_info'   => 'Nestled in the peaceful coastal enclave of Tanah Lot, Tabanan, Anagata Villa offers effortless access to sunset cliffs, pristine western-coast beaches, renowned surf breaks at Kedungu, and the vibrant cafes of Pererenan and Canggu just a short drive away.',
            'nearby'      => [
                'Tanah Lot Temple',
                'Kedungu Beach',
                'Pigstone Beach',
                'Pererenan & Canggu Dining',
                'Ngurah Rai International Airport',
            ],
            'facilities'  => [
                ['icon' => 'SWIMMING_POOL_BLK.png', 'label' => 'Private Swimming Pool'],
                ['icon' => 'AC_BLK.png', 'label' => 'Air Conditioning'],
                ['icon' => 'WIFI.png', 'label' => 'High-Speed Wi-Fi'],
                ['icon' => 'KITCHEN.png', 'label' => 'Full Kitchenette'],
                ['icon' => 'DININGTABLE.png', 'label' => 'Dining Pavilion'],
                ['icon' => 'OUTDOOR.png', 'label' => 'Outdoor Lounge'],
                ['icon' => 'SMART_TV.png', 'label' => 'Smart TV'],
                ['icon' => 'BATHTUB.png', 'label' => 'Bathtub'],
                ['icon' => 'PARKING_BLK.png', 'label' => 'Private Parking'],
                ['icon' => 'GUEST_SERVICE_BLK.png', 'label' => 'Villa Guest Service'],
                ['icon' => 'VIDEO_SURVEILLANCE_BLK.png', 'label' => 'CCTV Security'],
                ['icon' => 'AIRPORT_TRANSFER_BLK.png', 'label' => 'Airport Transfer (Add-on)'],
                ['icon' => 'BREAKFAST.png', 'label' => 'Breakfast (Add-on)'],
                ['icon' => 'EXTRA_BED_DOUBLE.png', 'label' => 'Extra Double Bed (Add-on)'],
                ['icon' => 'NO_SMOKING_BLK.png', 'label' => 'No Indoor Smoking'],
                ['icon' => 'NO_PET_BLK_1.png', 'label' => 'No Pets Allowed'],
            ],
        ];
    }

    /**
     * Authoritative catalog of Anagata Villa optional add-ons matching Postman specification.
     *
     * @return array<int, array<string, mixed>>
     */
    private function get_villa_addons_catalog(): array
    {
        return [
            [
                'name'        => 'breakfast',
                'label'       => 'Villa Breakfast',
                'description' => 'Fresh daily breakfast served per guest',
                'unit_label'  => '/ pax',
                'price'       => 100000,
                'icon'        => base_url('asset/img/icons/BREAKFAST.png'),
                'max'         => 20,
                'is_transfer' => false,
            ],
            [
                'name'        => 'extra_bed',
                'label'       => 'Extra Double Bed',
                'description' => 'Additional comfortable double bed setup',
                'unit_label'  => '/ unit',
                'price'       => 400000,
                'icon'        => base_url('asset/img/icons/EXTRA_BED_DOUBLE.png'),
                'max'         => 5,
                'is_transfer' => false,
            ],
            [
                'name'        => 'airport_transfer_avanza',
                'label'       => 'Airport Transfer (Avanza / Xpander)',
                'description' => 'Private airport pickup/drop-off • Max 5 pax',
                'unit_label'  => '/ trip',
                'price'       => 500000,
                'icon'        => base_url('asset/img/icons/AIRPORT_TRANSFER_BLK.png'),
                'max'         => 5,
                'is_transfer' => true,
            ],
            [
                'name'        => 'airport_transfer_hiace',
                'label'       => 'Airport Transfer (Toyota Hiace)',
                'description' => 'Spacious group airport transfer • Max 11 pax',
                'unit_label'  => '/ trip',
                'price'       => 750000,
                'icon'        => base_url('asset/img/icons/AIRPORT_TRANSFER_BLK.png'),
                'max'         => 5,
                'is_transfer' => true,
            ],
        ];
    }

    /**
     * Build cache-busted CSS link tag for dedicated villa stylesheet.
     */
    private function get_villa_css_tag(): string
    {
        $ver = file_exists(FCPATH . 'asset/css/villa.css') ? filemtime(FCPATH . 'asset/css/villa.css') : '1.0';
        return '<link href="' . base_url('asset/css/villa.css?v=' . $ver) . '" rel="stylesheet">';
    }

    /**
     * Build script tag for dedicated villa JavaScript.
     */
    private function get_villa_js_tags(bool $includeSlider = false): string
    {
        $ver = file_exists(FCPATH . 'asset/js/villa.js') ? filemtime(FCPATH . 'asset/js/villa.js') : '1.0';
        return '<script src="' . base_url('asset/js/villa.js?v=' . $ver) . '"></script>';
    }
}
