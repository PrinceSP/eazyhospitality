<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Base Controller for Eazy Hospitality Application
 *
 * Provides PHP 8.2 dynamic property deprecation immunity (#[AllowDynamicProperties]),
 * common view rendering wrapper, standardized JSON responses, and centralized
 * authentication / session guards.
 */
#[AllowDynamicProperties]
class MY_Controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Render an inner view wrapped inside a layout template.
     *
     * @param string $view   The view name (e.g. 'home', 'login', 'search_room')
     * @param array  $data   Data passed to both the inner view and the layout
     * @param string $layout Layout template view name (default: 'template')
     * @return void
     */
    protected function render_view(string $view, array $data = [], string $layout = 'template'): void
    {
        $data['content'] = $this->load->view($view, $data, true);
        $this->load->view($layout, $data);
    }

    /**
     * Guard route by ensuring an active user session/token exists.
     * Redirects to the specified path if unauthenticated.
     *
     * @param string $redirect Destination path if unauthenticated (default: 'login')
     * @return string The authenticated user token
     */
    protected function require_auth(string $redirect = 'login'): string
    {
        $token = $this->session->userdata('token');
        if (empty($token)) {
            redirect($redirect);
            exit;
        }
        return (string) $token;
    }

    /**
     * Get the active session token, or null if unauthenticated.
     *
     * @return string|null
     */
    protected function get_auth_token(): ?string
    {
        $token = $this->session->userdata('token');
        return !empty($token) ? (string) $token : null;
    }

    /**
     * Check whether the Anagata Villa module is currently locked (Coming Soon).
     *
     * @return bool
     */
    protected function is_villa_coming_soon(): bool
    {
        return (bool) $this->config->item('villa_coming_soon');
    }

    /**
     * Block access to Villa routes while the Anagata Villa module is marked Coming Soon.
     * Returns HTTP 503 JSON for AJAX/JSON requests, or redirects to the homepage grid.
     *
     * @return void
     */
    protected function guard_villa_available(): void
    {
        if (!$this->is_villa_coming_soon()) {
            return;
        }

        $acceptHeader = (string) $this->input->server('HTTP_ACCEPT');
        $isJsonRequest = $this->input->is_ajax_request()
            || strtolower((string) $this->router->fetch_method()) === 'price_preview'
            || stripos($acceptHeader, 'application/json') !== false;

        if ($isJsonRequest) {
            $this->output
                ->set_status_header(503)
                ->set_content_type('application/json', 'utf-8')
                ->set_output(json_encode([
                    'status'  => false,
                    'message' => 'Anagata Villa booking is coming soon.',
                ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))
                ->_display();
            exit;
        }

        redirect(base_url('#hotels'));
        exit;
    }

    /**
     * Send a standardized JSON HTTP response.
     *
     * @param mixed $data        Data payload to encode as JSON
     * @param int   $status_code HTTP status code (default: 200)
     * @return void
     */
    protected function json_response(mixed $data, int $status_code = 200): void
    {
        $this->output
            ->set_status_header($status_code)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    /**
     * Extract a readable error message from varied backend API error response shapes.
     *
     * @param mixed $response
     * @return string
     */
    protected function extract_api_error($response): string
    {
        if (is_string($response) && trim($response) !== '') {
            return trim($response);
        }

        if (is_array($response)) {
            $response = (object) $response;
        }

        if (is_object($response)) {
            if (!empty($response->message) && is_string($response->message)) {
                return trim($response->message);
            }
            if (!empty($response->msg) && is_string($response->msg)) {
                return trim($response->msg);
            }
            if (isset($response->data)) {
                if (is_string($response->data) && trim($response->data) !== '') {
                    return trim($response->data);
                }
                if (is_object($response->data)) {
                    foreach (['message', 'msg', 'error', 'details'] as $dataKey) {
                        if (!empty($response->data->{$dataKey}) && is_string($response->data->{$dataKey})) {
                            return trim($response->data->{$dataKey});
                        }
                    }
                }
            }
            if (!empty($response->problems) && is_array($response->problems)) {
                return implode('; ', array_map('strval', $response->problems));
            }
            if (!empty($response->details) && is_string($response->details)) {
                return trim($response->details);
            }
            if (!empty($response->error) && is_string($response->error)) {
                return trim($response->error);
            }
        }

        return 'Unknown error';
    }

    /**
     * Determine whether a car availability or booking API response indicates that
     * no driver is available (status/HTTP 502 with "Driver not available." message).
     *
     * Does not rely on legacy `driver: 0` payload properties and ignores generic
     * upstream 502 Bad Gateway errors whose body does not report driver unavailability.
     *
     * @param mixed $response
     * @return bool
     */
    protected function is_driver_unavailable_response($response): bool
    {
        if (!is_object($response) && !is_array($response)) {
            return false;
        }

        $statusCodes = [];
        $candidateMessages = [];

        $collect = static function ($source) use (&$statusCodes, &$candidateMessages): void {
            $entries = is_object($source) ? get_object_vars($source) : (is_array($source) ? $source : []);

            foreach (['http_code', 'status', 'statusCode', 'status_code', 'code'] as $codeKey) {
                if (isset($entries[$codeKey]) && is_numeric($entries[$codeKey])) {
                    $statusCodes[] = (int) $entries[$codeKey];
                }
            }
            foreach (['message', 'msg', 'error', 'details'] as $msgKey) {
                if (isset($entries[$msgKey]) && is_string($entries[$msgKey]) && trim($entries[$msgKey]) !== '') {
                    $candidateMessages[] = trim($entries[$msgKey]);
                }
            }
            if (isset($entries['problems']) && is_array($entries['problems'])) {
                foreach ($entries['problems'] as $problem) {
                    if (is_string($problem) && trim($problem) !== '') {
                        $candidateMessages[] = trim($problem);
                    }
                }
            }
            if (isset($entries['data']) && is_string($entries['data']) && trim($entries['data']) !== '') {
                $candidateMessages[] = trim($entries['data']);
            }
        };

        $collect($response);
        if (is_object($response) && isset($response->data) && (is_object($response->data) || is_array($response->data))) {
            $collect($response->data);
        } elseif (is_array($response) && isset($response['data']) && (is_object($response['data']) || is_array($response['data']))) {
            $collect($response['data']);
        }

        if (!in_array(502, $statusCodes, true)) {
            return false;
        }

        foreach ($candidateMessages as $msg) {
            if (stripos($msg, 'driver not available') !== false) {
                return true;
            }
        }

        return false;
    }

    /**
     * Extract and validate a hosted payment gateway URL from a backend API response.
     * Supports Midtrans/MHI (payment_page_url) and Xendit (invoice_url, payment_page_url, url).
     *
     * @param mixed $response
     * @return string|null
     */
    protected function extract_payment_url($response): ?string
    {
        $url = null;
        if (is_object($response)) {
            $candidates = [
                $response->payment_page_url ?? null,
                $response->invoice_url ?? null,
                $response->checkout_url ?? null,
                $response->redirect_url ?? null,
                $response->url ?? null,
            ];
            if (isset($response->data) && is_object($response->data)) {
                $candidates[] = $response->data->payment_page_url ?? null;
                $candidates[] = $response->data->invoice_url ?? null;
                $candidates[] = $response->data->checkout_url ?? null;
                $candidates[] = $response->data->redirect_url ?? null;
                $candidates[] = $response->data->url ?? null;
            }
            foreach ($candidates as $candidate) {
                if (is_string($candidate) && trim($candidate) !== '') {
                    $url = $candidate;
                    break;
                }
            }
        }

        if (!is_string($url)) {
            return null;
        }

        $url = trim($url);
        if ($url === '' || !preg_match('#^https?://#i', $url) || !filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        return $url;
    }

    /**
     * Determine whether a room booking list item is still pending payment.
     *
     * @param mixed $booking
     * @return bool
     */
    protected function is_room_booking_pending($booking): bool
    {
        if (!is_object($booking)) {
            return false;
        }

        return strcasecmp(trim((string) ($booking->active ?? '')), 'Open') === 0;
    }

    /**
     * Determine whether a villa booking list item is still pending payment.
     * Supports both active ("Open") and Xendit transaction_status ("PENDING", "UNPAID", "OPEN").
     *
     * @param mixed $booking
     * @return bool
     */
    protected function is_villa_booking_pending($booking): bool
    {
        if (!is_object($booking)) {
            return false;
        }

        $activeStr = trim((string) ($booking->active ?? ''));
        if ($activeStr !== '') {
            if (strcasecmp($activeStr, 'Open') === 0 || strcasecmp($activeStr, 'Pending') === 0) {
                return true;
            }
            if (in_array(strtolower($activeStr), ['settled', 'paid', 'cancelled', 'expired', '0', 'false'], true)) {
                return false;
            }
        }

        $rawStatus = strtoupper(trim((string) ($booking->transaction_status ?? ($booking->status ?? ''))));
        if (in_array($rawStatus, ['SETTLED', 'SETTLEMENT', 'PAID', 'CAPTURE', 'SUCCESS', 'COMPLETED', 'CONFIRMED', 'CANCELLED', 'CANCELED', 'EXPIRED', 'FAILED'], true)) {
            return false;
        }

        if (in_array($rawStatus, ['PENDING', 'OPEN', 'UNPAID', 'WAITING'], true)) {
            return true;
        }

        if (isset($booking->active) && ($booking->active === 0 || $booking->active === '0' || $booking->active === false)) {
            return false;
        }

        return $rawStatus === '' && $activeStr === '';
    }

    /**
     * Determine whether a car rental booking list item is still pending payment.
     *
     * @param mixed $booking
     * @return bool
     */
    protected function is_car_booking_pending($booking): bool
    {
        if (!is_object($booking)) {
            return false;
        }

        $rawStatus = strtoupper(trim((string) ($booking->transaction_status ?? '')));
        if ($rawStatus === '' && isset($booking->status) && is_string($booking->status)) {
            $rawStatus = strtoupper(trim($booking->status));
        }
        if ($rawStatus === '' && isset($booking->active) && is_string($booking->active) && !is_numeric($booking->active)) {
            $rawStatus = strtoupper(trim($booking->active));
        }

        if (in_array($rawStatus, ['SETTLED', 'SETTLEMENT', 'PAID', 'CAPTURE', 'SUCCESS', 'COMPLETED', 'CONFIRMED', 'CANCELLED', 'CANCELED', 'EXPIRED', 'FAILED'], true)) {
            return false;
        }

        if (isset($booking->active) && ($booking->active === 0 || $booking->active === '0' || $booking->active === false)) {
            return false;
        }

        return true;
    }

    /**
     * Resolve the standardized car rental mode (1: With Driver, 2: Without Driver, 3: Airport Transfer)
     * from a booking_car API record.
     *
     * The backend `booking_car/list` endpoint returns the selected rental mode in `id_booking`
     * (1, 2, or 3) rather than `mode`, alongside driver/flight indicators (`id_driver`, `driver_name`,
     * `notes`, `pickup_detail`).
     *
     * @param mixed $booking
     * @return int 1, 2, or 3
     */
    protected function resolve_car_booking_mode($booking): int
    {
        if (!is_object($booking)) {
            return 1;
        }

        if (isset($booking->resolved_mode) && is_numeric($booking->resolved_mode)) {
            $resolved = (int) $booking->resolved_mode;
            if (in_array($resolved, [1, 2, 3], true)) {
                return $resolved;
            }
        }

        if (isset($booking->mode) && is_numeric($booking->mode)) {
            $explicitMode = (int) $booking->mode;
            if (in_array($explicitMode, [1, 2, 3], true)) {
                return $explicitMode;
            }
        }

        if (isset($booking->id_booking) && is_numeric($booking->id_booking)) {
            $bookingTypeId = (int) $booking->id_booking;
            if (in_array($bookingTypeId, [1, 2, 3], true)) {
                return $bookingTypeId;
            }
        }

        if (
            (isset($booking->id_driver) && is_numeric($booking->id_driver) && (int) $booking->id_driver === 0)
            || (isset($booking->driver) && ($booking->driver === 0 || $booking->driver === '0' || $booking->driver === false))
        ) {
            return 2;
        }

        $notes = is_string($booking->notes ?? null) ? $booking->notes : '';
        $pickupDetail = is_string($booking->pickup_detail ?? null) ? $booking->pickup_detail : '';
        $flightDetails = is_string($booking->flight_details ?? null) ? trim($booking->flight_details) : '';
        if (
            $flightDetails !== ''
            || stripos($notes, '[Flight:') !== false
            || stripos($pickupDetail, 'Flight:') !== false
            || (!empty($booking->from) && !empty($booking->to))
        ) {
            return 3;
        }

        return 1;
    }

    /**
     * Resolve the rental duration in days for a car booking record, prioritizing
     * backend-returned `number_day`/`night`/`days` and respecting Mode 1 inclusive
     * vs Mode 2 exclusive date ranges.
     *
     * @param mixed $booking
     * @param int   $mode
     * @return int
     */
    protected function resolve_car_booking_days($booking, int $mode): int
    {
        if ($mode === 3) {
            return 1;
        }

        if (is_object($booking)) {
            foreach (['number_day', 'night', 'days'] as $field) {
                if (isset($booking->{$field}) && is_numeric($booking->{$field}) && (int) $booking->{$field} > 0) {
                    return (int) $booking->{$field};
                }
            }

            $dateStart = (string) ($booking->date_start ?? '');
            $dateEnd = (string) ($booking->date_end ?? '');
            if ($dateStart !== '' && $dateEnd !== '') {
                try {
                    $start = new DateTime($dateStart);
                    $end = new DateTime($dateEnd);
                    $diffDays = (int) $end->diff($start)->days;
                    return max(1, $mode === 1 ? ($diffDays + 1) : $diffDays);
                } catch (Exception $e) {
                    return 1;
                }
            }
        }

        return 1;
    }

    /**
     * Enrich a list of car rental booking records with resolved mode, resolved duration,
     * and vehicle metadata (`car_name`, specs) looked up from the cached car catalog
     * when `booking_car/list` omits car metadata.
     *
     * @param array<int, mixed> $bookings
     * @return array<int, mixed>
     */
    protected function enrich_car_bookings(array $bookings): array
    {
        $needsCatalog = false;
        foreach ($bookings as $item) {
            if (!is_object($item)) {
                continue;
            }
            $mode = $this->resolve_car_booking_mode($item);
            $item->resolved_mode = $mode;
            $item->resolved_days = $this->resolve_car_booking_days($item, $mode);

            if (
                isset($item->id_car)
                && is_numeric($item->id_car)
                && (empty($item->car_name) || empty($item->transmission) || empty($item->seat_capacity))
            ) {
                $needsCatalog = true;
            }
        }

        if (!$needsCatalog) {
            return $bookings;
        }

        $catalogMap = $this->fetch_car_catalog_map();
        if (empty($catalogMap)) {
            return $bookings;
        }

        foreach ($bookings as $item) {
            if (is_object($item)) {
                $this->apply_car_catalog_metadata($item, $catalogMap);
            }
        }

        return $bookings;
    }

    /**
     * Enrich a single car rental booking object with resolved mode, duration, and vehicle metadata.
     *
     * @param object $booking
     * @return object
     */
    protected function enrich_car_booking(object $booking): object
    {
        $enriched = $this->enrich_car_bookings([$booking]);
        return is_object($enriched[0] ?? null) ? $enriched[0] : $booking;
    }

    /**
     * Fetch a cached map of `id_car => car object` from `booking_car/get_car` (mode=1 returns full fleet).
     *
     * @return array<int, object>
     */
    private function fetch_car_catalog_map(): array
    {
        if (!isset($this->apiclient) || !is_object($this->apiclient)) {
            return [];
        }

        try {
            $today = date('Y-m-d');
            $response = $this->apiclient->get('booking_car/get_car', [
                'mode'          => 1,
                'date_start'    => $today,
                'date_end'      => $today,
                'pickup_detail' => '-',
            ], 300);

            $cars = (is_object($response) && isset($response->data) && is_array($response->data))
                ? $response->data
                : [];

            // Fallback to self-drive catalog when mode=1 returns empty/502 (e.g. drivers unavailable today)
            if (empty($cars)) {
                $tomorrow = date('Y-m-d', strtotime('+1 day'));
                $fallbackResponse = $this->apiclient->get('booking_car/get_car', [
                    'mode'          => 2,
                    'date_start'    => $today,
                    'date_end'      => $tomorrow,
                    'pickup_detail' => '-',
                ], 300);

                if (is_object($fallbackResponse) && isset($fallbackResponse->data) && is_array($fallbackResponse->data)) {
                    $cars = $fallbackResponse->data;
                }
            }

            $map = [];
            foreach ($cars as $car) {
                if (is_object($car) && isset($car->id) && is_numeric($car->id)) {
                    $map[(int) $car->id] = $car;
                }
            }

            return $map;
        } catch (Exception $e) {
            log_message('error', 'Car catalog enrichment exception: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Merge missing vehicle descriptive metadata from the car catalog into a booking object
     * without overwriting authoritative booking pricing, dates, or status fields.
     *
     * @param object             $booking
     * @param array<int, object> $catalogMap
     * @return void
     */
    private function apply_car_catalog_metadata(object $booking, array $catalogMap): void
    {
        if (!isset($booking->id_car) || !is_numeric($booking->id_car)) {
            return;
        }

        $carId = (int) $booking->id_car;
        if (!isset($catalogMap[$carId])) {
            return;
        }

        $catalogCar = $catalogMap[$carId];
        $copyFields = [
            'car_name',
            'car_type',
            'seat_capacity',
            'transmission',
            'fuel',
            'year',
            'baggage_capacity',
            'car_cc',
        ];

        foreach ($copyFields as $field) {
            $existing = $booking->{$field} ?? null;
            $isMissing = $existing === null || (is_string($existing) && (trim($existing) === '' || trim($existing) === '-'));
            if ($isMissing && isset($catalogCar->{$field}) && $catalogCar->{$field} !== '') {
                $booking->{$field} = $catalogCar->{$field};
            }
        }

        if (empty($booking->car_photo) && empty($booking->car_image) && empty($booking->photo) && !empty($catalogCar->photo)) {
            $booking->photo = $catalogCar->photo;
        }
    }

    /**
     * Compute a positive booking duration (in days/nights) between two dates safely.
     *
     * @param string|null $dateStart
     * @param string|null $dateEnd
     * @param int         $minDays
     * @return int
     */
    protected function calculate_booking_duration(?string $dateStart, ?string $dateEnd, int $minDays = 1): int
    {
        if (empty($dateStart) || empty($dateEnd)) {
            return $minDays;
        }

        try {
            $start = new DateTime($dateStart);
            $end = new DateTime($dateEnd);
            $diff = $end->diff($start);
            $days = (int) ($diff->days ?: $diff->d);
            return max($minDays, $days);
        } catch (Exception $e) {
            return $minDays;
        }
    }
}
