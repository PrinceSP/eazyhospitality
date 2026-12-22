<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Car_rental extends MY_Controller {
  public function __construct()
  {
    parent::__construct();
  }

  public function index()
  {
    $rawMode = (int) ($this->input->get('mode') ?? 1);
    $data['mode'] = in_array($rawMode, [1, 2, 3], true) ? $rawMode : 1;
    $data['driver_unavailable'] = $this->session->flashdata('driver_unavailable');
    $data['google_maps_api_key'] = $this->config->item('google_maps_api_key');
    $data['js'] = '
    <script>
      $("input.date-pick").datepicker({
          startDate: "now()"
      });
    </script>
    ';
    $data['content'] = $this->load->view("search_car", $data, TRUE);
    $this->load->view("template", $data);
  }

  public function search()
  {
    $rawMode = (int) ($this->input->get('mode') ?? 1);
    $mode = in_array($rawMode, [1, 2, 3], true) ? $rawMode : 1;

    $input = $this->input->get();
    if (!is_array($input)) {
      $input = [];
    }
    $input['mode'] = $mode;

    if ($mode === 3) {
      if (!empty($input['airport_date_start'])) {
        $input['date_start'] = $input['airport_date_start'];
      }
      $input['date_end'] = $input['date_start'] ?? '';
    } else {
      $dateStart = trim((string) ($input['date_start'] ?? ''));
      $dateEnd = trim((string) ($input['date_end'] ?? ''));
      $days = max(1, (int) ($input['days'] ?? 1));

      if ($dateStart !== '') {
        if ($mode === 2) {
          // Mode 2 (Without Driver, 24h self-drive) uses exclusive end date (night = date_end - date_start >= 1)
          if ($dateEnd === '' || $dateEnd <= $dateStart) {
            $dateEnd = date('Y-m-d', strtotime($dateStart . ' +' . $days . ' days'));
          }
        } else {
          // Mode 1 (With Driver, 12h/day) preserves existing inclusive date range behavior
          if ($dateEnd === '' || $dateEnd < $dateStart) {
            $dateEnd = date('Y-m-d', strtotime($dateStart . ' +' . ($days - 1) . ' days'));
          }
        }
      }

      $input['date_start'] = $dateStart;
      $input['date_end'] = $dateEnd;
    }

    $params = [
      'mode' => $mode,
      'date_start' => $input['date_start'] ?? '',
      'date_end' => $input['date_end'] ?? '',
      'pickup_lat' => $input['pickup_lat'] ?? '',
      'pickup_long' => $input['pickup_long'] ?? '',
      'pickup_name' => trim((string) ($input['pickup_name'] ?? '')),
      'pickup_detail' => trim((string) ($input['pickup_detail'] ?? ''))
    ];

    if ($mode === 3) {
      $params['from'] = trim((string) ($input['from'] ?? $input['airport_from'] ?? $input['pickup_name'] ?? ''));
      $params['to'] = trim((string) ($input['to'] ?? $input['airport_to'] ?? $input['pickup_detail'] ?? ''));
      if ($params['pickup_name'] === '') $params['pickup_name'] = $params['from'];
      if ($params['pickup_detail'] === '') $params['pickup_detail'] = $params['to'];
    }

    // Backend booking_car/get_car expects a non-empty pickup_detail string
    if ($params['pickup_detail'] === '') {
      $params['pickup_detail'] = ($params['pickup_name'] !== '') ? $params['pickup_name'] : '-';
    }

    // Store normalized search params in session for subsequent steps
    $this->session->set_userdata('car_search_params', $input);

    $response = $this->apiclient->get("booking_car/get_car", $params, 60);

    if ($this->is_unauthorized_api_response($response)) {
      $queryString = (string) $this->input->server('QUERY_STRING');
      $returnUrl = base_url('car_rental/search') . ($queryString !== '' ? '?' . $queryString : '');
      $this->session->set_userdata('previous_page', $returnUrl);
      $unauthData['content'] = $this->load->view('unauthorized', [], TRUE);
      $this->load->view('withoutfoothead', $unauthData);
      return;
    }

    $flashDriverUnavailable = $this->session->flashdata('driver_unavailable');
    $data['driver_unavailable'] = is_array($flashDriverUnavailable) ? $flashDriverUnavailable : null;
    $data['api_error'] = null;

    if ($this->is_driver_unavailable_response($response)) {
      log_message('info', 'Car_rental::search driver unavailable (mode=' . $mode . ', ' . $params['date_start'] . '..' . $params['date_end'] . '): ' . json_encode($response));
      $data['driver_unavailable'] = [
        'car_name'   => is_array($flashDriverUnavailable) ? (string) ($flashDriverUnavailable['car_name'] ?? '') : '',
        'date_start' => $params['date_start'] ?? '',
        'date_end'   => $params['date_end'] ?? '',
        'mode'       => $mode,
        'message'    => $this->extract_api_error($response),
      ];
      $data['cars'] = [];
    } elseif ($this->is_failed_api_response($response)) {
      $errMsg = $this->extract_api_error($response);
      log_message('error', 'Car_rental::search API error (mode=' . $mode . ', ' . $params['date_start'] . '..' . $params['date_end'] . '): ' . $errMsg);
      $data['api_error'] = $errMsg;
      $data['cars'] = [];
    } else {
      $data['cars'] = (isset($response->data) && is_array($response->data)) ? $response->data : [];
    }

    $data['search_params'] = $input;
    $data['mode'] = $mode;
    $data['google_maps_api_key'] = $this->config->item('google_maps_api_key');

    $data['js'] = '
    <script>
      $("input.date-pick").datepicker({
          startDate: "now()"
      });
    </script>
    ';

    $data['content'] = $this->load->view("search_car", $data, TRUE);
    $this->load->view("template", $data);
  }

  public function display_price($id_car)
  {
    $rawMode = (int) ($this->input->get('mode') ?? 1);
    $mode = in_array($rawMode, [1, 2, 3], true) ? $rawMode : 1;
    $driver = ($mode === 2) ? 0 : 1;

    $sessionSearch = $this->session->userdata('car_search_params');
    $getParams = $this->input->get();
    $searchParams = array_merge(
      is_array($sessionSearch) ? $sessionSearch : [],
      is_array($getParams) ? $getParams : []
    );

    $dateStart = trim((string) ($this->input->get('date_start') ?? ($searchParams['date_start'] ?? date('Y-m-d'))));
    if ($mode === 3) {
      $airportDate = $this->input->get('airport_date_start') ?? ($searchParams['airport_date_start'] ?? null);
      if ($airportDate) {
        $dateStart = trim((string) $airportDate);
      }
    }

    $dateEnd = trim((string) ($this->input->get('date_end') ?? ($searchParams['date_end'] ?? '')));

    if ($mode === 3) {
      $dateEnd = $dateStart;
    } else {
      $days = max(1, (int) ($this->input->get('days') ?? ($searchParams['days'] ?? 1)));
      if ($mode === 2) {
        if ($dateEnd === '' || $dateEnd <= $dateStart) {
          $dateEnd = date('Y-m-d', strtotime($dateStart . ' +' . $days . ' days'));
        }
      } else {
        if ($dateEnd === '' || $dateEnd < $dateStart) {
          $dateEnd = date('Y-m-d', strtotime($dateStart . ' +' . ($days - 1) . ' days'));
        }
      }
    }

    $params = [
      'mode' => $mode,
      'date_start' => $dateStart,
      'date_end' => $dateEnd,
      'id_car' => $id_car,
      'driver' => $driver
    ];

    if ($mode === 3) {
      $params['from'] = trim((string) ($this->input->get('from') ?? $this->input->get('airport_from') ?? $searchParams['from'] ?? $searchParams['pickup_name'] ?? ''));
      $params['to'] = trim((string) ($this->input->get('to') ?? $this->input->get('airport_to') ?? $searchParams['to'] ?? $searchParams['pickup_detail'] ?? ''));
      $params['pickup_name'] = $params['from'];
      $params['pickup_detail'] = $params['to'];
    }

    // Corrected: Use display_price to get the specific price calculation for a car (backend-calculated)
    $priceResponse = $this->apiclient->get("booking_car/display_price", $params);
    if ($this->is_unauthorized_api_response($priceResponse)) {
      $queryString = (string) $this->input->server('QUERY_STRING');
      $returnUrl = base_url('car_rental/display_price/' . rawurlencode((string) $id_car)) . ($queryString !== '' ? '?' . $queryString : '');
      $this->session->set_userdata('previous_page', $returnUrl);
      $unauthData['content'] = $this->load->view('unauthorized', [], TRUE);
      $this->load->view('withoutfoothead', $unauthData);
      return;
    }
    if ($this->is_driver_unavailable_response($priceResponse)) {
      $this->handle_display_price_driver_unavailable($priceResponse, $id_car, $mode, $dateStart, $dateEnd, $searchParams);
      return;
    }
    $data['price_data'] = $priceResponse->data ?? null;

    // Fetch catalog to get car info (name, etc.) using normalized params matching search()
    $catalogParams = [
      'mode' => $mode,
      'date_start' => $dateStart,
      'date_end' => $dateEnd,
      'pickup_lat' => $searchParams['pickup_lat'] ?? '',
      'pickup_long' => $searchParams['pickup_long'] ?? '',
      'pickup_name' => trim((string) ($searchParams['pickup_name'] ?? '')),
      'pickup_detail' => trim((string) ($searchParams['pickup_detail'] ?? ''))
    ];
    if ($mode === 3) {
      $catalogParams['from'] = $params['from'] ?? trim((string) ($searchParams['from'] ?? $searchParams['pickup_name'] ?? ''));
      $catalogParams['to'] = $params['to'] ?? trim((string) ($searchParams['to'] ?? $searchParams['pickup_detail'] ?? ''));
      if ($catalogParams['pickup_name'] === '') $catalogParams['pickup_name'] = $catalogParams['from'];
      if ($catalogParams['pickup_detail'] === '') $catalogParams['pickup_detail'] = $catalogParams['to'];
    }
    if ($catalogParams['pickup_detail'] === '') {
      $catalogParams['pickup_detail'] = ($catalogParams['pickup_name'] !== '') ? $catalogParams['pickup_name'] : '-';
    }

    $catalogResponse = $this->apiclient->get("booking_car/get_car", $catalogParams, 60);
    if ($this->is_unauthorized_api_response($catalogResponse)) {
      $queryString = (string) $this->input->server('QUERY_STRING');
      $returnUrl = base_url('car_rental/display_price/' . rawurlencode((string) $id_car)) . ($queryString !== '' ? '?' . $queryString : '');
      $this->session->set_userdata('previous_page', $returnUrl);
      $unauthData['content'] = $this->load->view('unauthorized', [], TRUE);
      $this->load->view('withoutfoothead', $unauthData);
      return;
    }
    if ($this->is_driver_unavailable_response($catalogResponse)) {
      $this->handle_display_price_driver_unavailable($catalogResponse, $id_car, $mode, $dateStart, $dateEnd, $searchParams);
      return;
    }

    $cars = (isset($catalogResponse->data) && is_array($catalogResponse->data)) ? $catalogResponse->data : [];
    $data['car_info'] = null;
    foreach ($cars as $car) {
      if (is_object($car) && isset($car->id) && (string) $car->id === (string) $id_car) {
        $data['car_info'] = $car;
        break;
      }
    }

    $data['search_params'] = $searchParams;
    $data['search_params']['mode'] = $mode;
    $data['search_params']['date_start'] = $dateStart;
    $data['search_params']['date_end'] = $dateEnd;
    $data['id_car'] = $id_car;
    $data['mode'] = $mode;
    $data['driver'] = $driver;

    if (!$data['price_data'] || !$data['car_info']) {
      $errDetail = !$data['price_data']
        ? $this->extract_api_error($priceResponse)
        : $this->extract_api_error($catalogResponse);
      log_message('error', 'Car_rental::display_price failed (id_car=' . $id_car . ', mode=' . $mode . '): ' . $errDetail);
      show_error("Failed to fetch car details or price calculation.");
    }

    // Store selected car + price in session for booking steps
    $this->session->set_userdata('car_selected', [
      'car_info'      => $data['car_info'],
      'price_data'    => $data['price_data'],
      'search_params' => $data['search_params'],
      'mode'          => $mode,
      'driver'        => $driver,
      'id_car'        => $id_car
    ]);

    $data['content'] = $this->load->view("car_detail", $data, TRUE);
    $this->load->view("template", $data);
  }

  public function booking_step1()
  {
    // Gate: require login
    if (!$this->session->userdata('token')) {
      redirect(base_url('login'));
    }

    $selected = $this->session->userdata('car_selected');
    if (!$selected) {
      redirect(base_url('car_rental'));
    }

    // Handle form POST (user submits step 1)
    if ($this->input->post()) {
      $postData = $this->input->post();
      $postData['id_ktp_guest'] = trim((string) ($postData['id_ktp_guest'] ?? ''));
      if ($postData['id_ktp_guest'] === '') {
        $postData['id_ktp_guest'] = trim((string) ($this->session->userdata('ktp') ?? ''));
      }
      if (($selected['mode'] ?? 1) == 3) {
        $postData['from'] = $postData['from'] ?? $postData['pickup_name'] ?? $selected['search_params']['from'] ?? '';
        $postData['to'] = $postData['to'] ?? $postData['dropoff_name'] ?? $postData['pickup_detail'] ?? $selected['search_params']['to'] ?? '';
      }
      $this->session->set_userdata('car_booking_details', $postData);
      redirect(base_url('car_rental/booking_step2'));
      return;
    }

    // Backfill KTP / phone_number into session if missing (e.g. sessions created prior to login update)
    if (empty($this->session->userdata('ktp')) || empty($this->session->userdata('phone_number'))) {
      $profileResponse = $this->apiclient->get("users/profile");
      $profileData = $profileResponse->data ?? null;
      if ($profileData) {
        $sessionPatch = [];
        if (empty($this->session->userdata('ktp')) && !empty($profileData->id_ktp)) {
          $sessionPatch['ktp'] = $profileData->id_ktp;
        }
        if (empty($this->session->userdata('phone_number')) && !empty($profileData->phone_number_1)) {
          $sessionPatch['phone_number'] = $profileData->phone_number_1;
        }
        if (!empty($sessionPatch)) {
          $this->session->set_userdata($sessionPatch);
        }
      }
    }

    // GET: show form
    $data['selected'] = $selected;
    $data['mode'] = $selected['mode'];
    $data['google_maps_api_key'] = $this->config->item('google_maps_api_key');
    $data['content'] = $this->load->view("car_booking_step1", $data, TRUE);
    $this->load->view("withoutfoothead", $data);
  }

  public function booking_step2()
  {
    if (!$this->session->userdata('token')) {
      redirect(base_url('login'));
    }

    $selected = $this->session->userdata('car_selected');
    $details = $this->session->userdata('car_booking_details');
    if (!$selected || !$details) {
      redirect(base_url('car_rental'));
    }

    // Store payment data for payment methods page
    $this->session->set_userdata('car_payment_data', [
      'selected' => $selected,
      'details'  => $details
    ]);

    $data['selected'] = $selected;
    $data['details'] = $details;
    $data['mode'] = $selected['mode'];
    $data['content'] = $this->load->view("car_booking_step2", $data, TRUE);
    $this->load->view("withoutfoothead", $data);
  }

  public function car_payment_methods()
  {
    if (!$this->session->userdata('token')) {
      redirect(base_url('login'));
      return;
    }

    $paymentData = $this->session->userdata('car_payment_data');
    if (!$paymentData) {
      redirect(base_url('car_rental'));
      return;
    }

    $data['is_pending'] = false;
    $data['payment'] = $paymentData;
    $data['payment_error'] = $this->session->flashdata('payment_error');
    $data['driver_unavailable'] = $this->session->flashdata('driver_unavailable');
    $data['page_title'] = 'Choose Payment Method | Eazy Hospitality';
    $data['content'] = $this->load->view("car_payment_methods", $data, TRUE);
    $this->load->view("withoutfoothead", $data);
  }

  /**
   * Display booking details and voucher summary for a specific car rental
   * reservation opened from My Booking.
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
      redirect(base_url('mybooking?tab=cars'));
      return;
    }

    $bookingStatus = trim((string) ($status !== '' ? $status : ($this->uri->segment(4) ?? '')));

    $lookup = $this->fetch_car_booking_by_id($bookingId);
    $booking = $lookup['booking'];
    $apiError = $lookup['error'];

    if ($booking === null && $apiError === null) {
      $apiError = 'Car rental booking was not found.';
    }

    $mode = $this->resolve_car_booking_mode($booking);
    $days = $this->resolve_car_booking_days($booking, $mode);

    $documents = is_object($booking)
      ? $this->extract_booking_documents($booking)
      : ['receipt_url' => '', 'confirmation_url' => '', 'extra_documents' => []];

    $data['booking_id'] = $bookingId;
    $data['status'] = $bookingStatus;
    $data['booking'] = $booking;
    $data['mode'] = $mode;
    $data['days'] = $days;
    $data['is_pending'] = is_object($booking)
      ? $this->is_car_booking_pending($booking)
      : in_array(strtoupper($bookingStatus), ['OPEN', 'PENDING', 'UNPAID'], true);
    $data['payment_url'] = is_object($booking) ? ($this->extract_payment_url($booking) ?? '') : '';
    $data['receipt_url'] = $documents['receipt_url'];
    $data['confirmation_url'] = $documents['confirmation_url'];
    $data['extra_documents'] = $documents['extra_documents'];
    $data['download_error'] = $this->session->flashdata('car_detail_error');
    $data['api_error'] = $apiError;

    $this->render_view('car_booking_details', $data);
  }

  /**
   * Proxy and download the car booking confirmation PDF from /download/confirmation/car/:id.
   *
   * @param string|null $id
   */
  public function download_confirmation($id = null)
  {
    $this->stream_car_booking_document('confirmation', $id);
  }

  /**
   * Proxy and download the car booking receipt PDF from /download/receipt/car/:id.
   *
   * @param string|null $id
   */
  public function download_receipt($id = null)
  {
    $this->stream_car_booking_document('receipt', $id);
  }

  /**
   * Display the car payment method screen to change the payment method
   * for an existing pending car rental booking from My Booking.
   *
   * @param string|null $bookingId
   */
  public function pending_payment_methods($bookingId = null)
  {
    if (!$this->session->userdata('token')) {
      redirect(base_url('login'));
      return;
    }

    $bookingId = trim((string) ($bookingId ?? ''));
    if ($bookingId === '') {
      $this->session->set_flashdata('mybooking_error', 'Invalid car booking ID.');
      redirect(base_url('mybooking?tab=cars'));
      return;
    }

    $lookup = $this->fetch_car_booking_by_id($bookingId);
    if ($lookup['error'] !== null) {
      $this->session->set_flashdata('mybooking_error', $lookup['error']);
      redirect(base_url('mybooking?tab=cars'));
      return;
    }

    $matchedCar = $lookup['booking'];
    if (!$matchedCar) {
      $this->session->set_flashdata('mybooking_error', 'Pending car rental booking was not found.');
      redirect(base_url('mybooking?tab=cars'));
      return;
    }

    if (!$this->is_car_booking_pending($matchedCar)) {
      $this->session->set_flashdata('mybooking_error', 'Payment method can only be changed while a booking is still pending.');
      redirect(base_url('mybooking?tab=cars'));
      return;
    }

    $modeLabels = [1 => 'Rent with Driver', 2 => 'Rent without Driver', 3 => 'Airport Transfer'];
    $mode = $this->resolve_car_booking_mode($matchedCar);
    $dateStart = (string) ($matchedCar->date_start ?? '-');
    $dateEnd = (string) ($matchedCar->date_end ?? '-');
    $days = $this->resolve_car_booking_days($matchedCar, $mode);

    $guestName = trim((string) ($matchedCar->customer_name_guest ?? ''));
    if ($guestName === '' || $guestName === '-') {
      $guestName = trim((string) ($matchedCar->customer_name ?? '-'));
    }

    $data['is_pending'] = true;
    $data['pending_booking'] = [
      'booking_id'    => (string) ($matchedCar->id ?? $matchedCar->booking_id ?? $bookingId),
      'car_name'      => (string) ($matchedCar->car_name ?? ($matchedCar->name ?? 'Car Rental')),
      'mode'          => $mode,
      'mode_label'    => $modeLabels[$mode] ?? 'Rent with Driver',
      'date_start'    => $dateStart,
      'date_end'      => $dateEnd,
      'time'          => trim((string) ($matchedCar->time ?? '')),
      'days'          => $days,
      'customer_name' => $guestName !== '' ? $guestName : '-',
      'price'         => (float) ($matchedCar->price ?? ($matchedCar->total ?? 0)),
    ];
    $data['payment_error'] = $this->session->flashdata('payment_error');
    $data['page_title'] = 'Change Payment Method | Eazy Hospitality';

    $data['content'] = $this->load->view("car_payment_methods", $data, TRUE);
    $this->load->view("withoutfoothead", $data);
  }

  /**
   * Fetch the authenticated user's car rental booking by ID from booking_car/list.
   *
   * @param string $bookingId
   * @return array{booking: ?object, error: ?string}
   */
  private function fetch_car_booking_by_id(string $bookingId): array
  {
    try {
      $carResponse = $this->apiclient->get("booking_car/list");
    } catch (Exception $e) {
      log_message('error', 'Car booking fetch exception: ' . $e->getMessage());
      return [
        'booking' => null,
        'error'   => 'Unable to connect to the car rental service. Please try again later.',
      ];
    }

    if (is_object($carResponse) && isset($carResponse->status) && ($carResponse->status === false || $carResponse->status === 0 || $carResponse->status === '0')) {
      $errMsg = $this->extract_api_error($carResponse);
      log_message('error', 'Car booking fetch API error: ' . $errMsg);
      return [
        'booking' => null,
        'error'   => 'Failed to verify car booking details: ' . $errMsg,
      ];
    }

    $carBookings = (is_object($carResponse) && isset($carResponse->data) && is_array($carResponse->data))
      ? $carResponse->data
      : [];

    foreach ($carBookings as $item) {
      if (!is_object($item)) {
        continue;
      }
      $itemId = trim((string) ($item->id ?? $item->booking_id ?? ''));
      if ($itemId !== '' && $itemId === $bookingId) {
        return [
          'booking' => $this->enrich_car_booking($item),
          'error'   => null,
        ];
      }
    }

    return [
      'booking' => null,
      'error'   => null,
    ];
  }

  /**
   * Resolve document download URLs (receipt, booking confirmation, and any extra PDFs)
   * from a car booking payload, supporting flat keys, arrays, nested objects,
   * unencoded spaces, and relative API paths.
   *
   * @param object $booking
   * @return array{receipt_url: string, confirmation_url: string, extra_documents: array<int, array{label: string, url: string}>}
   */
  private function extract_booking_documents(object $booking): array
  {
    $receiptKeys = [
      'receipt', 'receipt_url', 'receipt_pdf', 'receipt_file', 'receipt_link',
      'file_receipt', 'pdf_receipt', 'download_receipt',
      'e_kwitansi', 'kwitansi', 'kwitansi_url', 'kwitansi_pdf',
      'invoice_pdf', 'invoice_file', 'receiptUrl', 'receiptPdf', 'invoicePdf',
    ];

    $confirmationKeys = [
      'confirmation', 'confirmation_url', 'confirmation_pdf', 'confirmation_file', 'confirmation_link',
      'booking_confirmation', 'booking_confirmation_url', 'booking_confirmation_pdf', 'booking_confirmation_file',
      'file_confirmation', 'pdf_confirmation', 'download_confirmation',
      'voucher', 'voucher_url', 'voucher_pdf', 'voucher_file', 'e_voucher', 'evoucher',
      'confirmationUrl', 'confirmationPdf', 'bookingConfirmation', 'bookingConfirmationUrl', 'voucherUrl',
    ];

    $genericDocKeys = [
      'pdf', 'pdf_url', 'pdf_file', 'file_pdf', 'document', 'document_url', 'document_pdf',
      'file', 'file_url', 'download_url', 'download_pdf', 'attachment', 'e_ticket', 'eticket',
      'pdfUrl', 'pdfFile', 'documentUrl', 'fileUrl', 'downloadUrl',
    ];

    $receiptUrl = $this->find_document_url_by_keys($booking, $receiptKeys);
    $confirmationUrl = $this->find_document_url_by_keys($booking, $confirmationKeys);
    $extraDocuments = [];

    $seenUrls = [];
    if ($receiptUrl !== '') {
      $seenUrls[$receiptUrl] = true;
    }
    if ($confirmationUrl !== '') {
      $seenUrls[$confirmationUrl] = true;
    }

    $discovered = [];
    $this->discover_document_urls($booking, $genericDocKeys, $discovered, '', 0);

    foreach ($discovered as $entry) {
      $url = $entry['url'];
      if (isset($seenUrls[$url])) {
        continue;
      }

      $hint = strtolower($entry['key'] . ' ' . $url);
      if ($receiptUrl === '' && preg_match('/receipt|kwitansi|invoice/', $hint)) {
        $receiptUrl = $url;
        $seenUrls[$url] = true;
      } elseif ($confirmationUrl === '' && preg_match('/confirm|voucher|booking|ticket|pdf|file|doc/', $hint)) {
        $confirmationUrl = $url;
        $seenUrls[$url] = true;
      } else {
        $extraDocuments[] = [
          'label' => $this->format_document_label($entry['key']),
          'url'   => $url,
        ];
        $seenUrls[$url] = true;
      }
    }

    return [
      'receipt_url'      => $receiptUrl,
      'confirmation_url' => $confirmationUrl,
      'extra_documents'  => $extraDocuments,
    ];
  }

  /**
   * Search a booking object (and common nested containers) for the first valid document URL
   * matching any of the given property keys.
   *
   * @param object             $booking
   * @param array<int, string> $keys
   * @return string
   */
  private function find_document_url_by_keys(object $booking, array $keys): string
  {
    $containers = $this->collect_booking_containers($booking);
    foreach ($containers as $container) {
      foreach ($keys as $key) {
        if (isset($container->{$key})) {
          $url = $this->extract_url_from_value($container->{$key}, true);
          if ($url !== '' && !$this->is_non_document_url($url)) {
            return $url;
          }
        }
      }
    }

    return '';
  }

  /**
   * Recursively scan a booking payload for PDF or document download URLs under
   * generic or unexpected field names while excluding photos and checkout links.
   *
   * @param mixed                                        $node
   * @param array<int, string>                           $genericDocKeys
   * @param array<int, array{key: string, url: string}>  $results
   * @param string                                       $parentKey
   * @param int                                          $depth
   * @return void
   */
  private function discover_document_urls($node, array $genericDocKeys, array &$results, string $parentKey, int $depth): void
  {
    if ($depth > 3) {
      return;
    }

    $excludedKeys = [
      'payment_page_url', 'checkout_url', 'redirect_url', 'snap_url', 'xendit_url',
      'car_photo', 'car_image', 'photo', 'photos', 'image', 'images',
      'room_photo', 'project_photo', 'villa_photo', 'thumbnail', 'icon', 'avatar', 'cover',
    ];

    if (is_object($node)) {
      $entries = get_object_vars($node);
    } elseif (is_array($node)) {
      $entries = $node;
    } else {
      return;
    }

    foreach ($entries as $rawKey => $val) {
      $key = is_string($rawKey) ? $rawKey : $parentKey;
      $lowerKey = strtolower($key);

      if (in_array($lowerKey, $excludedKeys, true)) {
        continue;
      }

      // Decode nested JSON strings (e.g. $booking->json)
      if (is_string($val) && $lowerKey === 'json') {
        $decoded = json_decode($val);
        if (is_object($decoded) || is_array($decoded)) {
          $this->discover_document_urls($decoded, $genericDocKeys, $results, $key, $depth + 1);
        }
        continue;
      }

      if (is_string($val)) {
        $isExplicitGeneric = in_array($key, $genericDocKeys, true) || in_array($lowerKey, $genericDocKeys, true);
        $looksLikeDoc = $isExplicitGeneric
          || preg_match('/\.pdf(\?.*|#.*)?$/i', trim($val))
          || preg_match('#/(download|confirmation|receipt|voucher|kwitansi|pdf)/#i', trim($val));

        if ($looksLikeDoc) {
          $normalized = $this->normalize_document_url($val, $isExplicitGeneric);
          if ($normalized !== '' && !$this->is_non_document_url($normalized)) {
            $results[] = ['key' => $key, 'url' => $normalized];
          }
        }
      } elseif (is_array($val) || is_object($val)) {
        $this->discover_document_urls($val, $genericDocKeys, $results, $key, $depth + 1);
      }
    }
  }

  /**
   * Collect the root booking object plus common nested containers (decoded json, files, detail, etc.).
   *
   * @param object $booking
   * @return array<int, object>
   */
  private function collect_booking_containers(object $booking): array
  {
    $containers = [$booking];
    $nestedKeys = ['data', 'detail', 'details', 'files', 'documents', 'document', 'attachment', 'attachments', 'payment', 'transaction', 'invoice', 'meta', 'json'];

    foreach ($nestedKeys as $nestedKey) {
      if (!isset($booking->{$nestedKey})) {
        continue;
      }
      $val = $booking->{$nestedKey};
      if (is_object($val)) {
        $containers[] = $val;
      } elseif (is_string($val) && $nestedKey === 'json') {
        $decoded = json_decode($val);
        if (is_object($decoded)) {
          $containers[] = $decoded;
        }
      }
    }

    return $containers;
  }

  /**
   * Extract a normalized document URL from a string, array, or nested object value.
   *
   * @param mixed $val
   * @param bool  $allowRelativePath
   * @return string
   */
  private function extract_url_from_value($val, bool $allowRelativePath): string
  {
    if (is_string($val)) {
      return $this->normalize_document_url($val, $allowRelativePath);
    }

    if (is_array($val)) {
      foreach ($val as $item) {
        $url = $this->extract_url_from_value($item, $allowRelativePath);
        if ($url !== '') {
          return $url;
        }
      }
      return '';
    }

    if (is_object($val)) {
      foreach (['url', 'link', 'href', 'path', 'file', 'pdf', 'download_url'] as $subKey) {
        if (isset($val->{$subKey})) {
          $url = $this->extract_url_from_value($val->{$subKey}, $allowRelativePath);
          if ($url !== '') {
            return $url;
          }
        }
      }
    }

    return '';
  }

  /**
   * Normalize and validate an HTTP(S) or API-relative document URL safely,
   * encoding spaces and rejecting non-HTTP schemes.
   *
   * @param string $raw
   * @param bool   $allowRelativePath
   * @return string
   */
  private function normalize_document_url(string $raw, bool $allowRelativePath = false): string
  {
    $url = trim($raw);
    if ($url === '' || $url === '-' || preg_match('/[\x00-\x1F\x7F]/', $url)) {
      return '';
    }

    if (preg_match('/^(javascript|data|vbscript|file):/i', $url)) {
      return '';
    }

    if (preg_match('#^https?://#i', $url)) {
      $candidate = $url;
    } elseif (strpos($url, '//') === 0) {
      $candidate = 'https:' . $url;
    } elseif (strpos($url, '/') === 0) {
      $origin = $this->get_api_origin();
      $candidate = $origin !== '' ? $origin . $url : '';
    } elseif ($allowRelativePath && (preg_match('/\.pdf(\?.*|#.*)?$/i', $url) || preg_match('#^[a-z0-9_\-]+/[a-z0-9_\-\/. %]+$#i', $url))) {
      $origin = $this->get_api_origin();
      $candidate = $origin !== '' ? $origin . '/' . ltrim($url, '/') : '';
    } else {
      return '';
    }

    if ($candidate === '') {
      return '';
    }

    $candidate = str_replace(' ', '%20', $candidate);
    if (!preg_match('#^https?://#i', $candidate) || !filter_var($candidate, FILTER_VALIDATE_URL)) {
      return '';
    }

    return $candidate;
  }

  /**
   * Check whether a URL points to a non-document asset (image or hosted payment checkout page).
   *
   * @param string $url
   * @return bool
   */
  private function is_non_document_url(string $url): bool
  {
    $path = (string) (parse_url($url, PHP_URL_PATH) ?? '');
    if (preg_match('/\.(jpg|jpeg|png|webp|gif|svg|ico)$/i', $path)) {
      return true;
    }

    $host = strtolower((string) (parse_url($url, PHP_URL_HOST) ?? ''));
    if ((strpos($host, 'midtrans.com') !== false || strpos($host, 'xendit.co') !== false) && !preg_match('/\.pdf$/i', $path)) {
      return true;
    }

    return false;
  }

  /**
   * Resolve the API host origin (scheme + host + optional port) from config api_url.
   *
   * @return string
   */
  private function get_api_origin(): string
  {
    $apiUrl = is_object($this->config ?? null) ? (string) $this->config->item('api_url') : '';
    if ($apiUrl === '') {
      $apiUrl = 'https://admin.eazyproperty.co.id/api/v1/';
    }

    $parts = parse_url($apiUrl);
    if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
      return '';
    }

    $origin = $parts['scheme'] . '://' . $parts['host'];
    if (!empty($parts['port'])) {
      $origin .= ':' . $parts['port'];
    }

    return $origin;
  }

  /**
   * Convert a raw API field name into a human-friendly download button label.
   *
   * @param string $key
   * @return string
   */
  private function format_document_label(string $key): string
  {
    $clean = trim((string) preg_replace('/[_\-]+/', ' ', $key));
    $clean = trim((string) preg_replace('/\b(url|link|file)\b/i', '', $clean));
    if ($clean === '') {
      return 'Download Document (PDF)';
    }

    return 'Download ' . ucwords(strtolower($clean));
  }

  /**
   * Determine whether a car rental booking record is in a paid/confirmed state.
   *
   * @param object $booking
   * @return bool
   */
  private function is_car_booking_paid(object $booking): bool
  {
    if (isset($booking->active) && ($booking->active === 0 || $booking->active === '0' || $booking->active === false)) {
      return false;
    }

    $rawStatus = trim((string) ($booking->transaction_status ?? ''));
    if ($rawStatus === '' && isset($booking->status) && is_string($booking->status)) {
      $rawStatus = trim($booking->status);
    }
    if ($rawStatus === '' && isset($booking->active) && is_string($booking->active) && !is_numeric($booking->active)) {
      $rawStatus = trim($booking->active);
    }

    return in_array(
      strtoupper($rawStatus),
      ['SETTLED', 'SETTLEMENT', 'PAID', 'CAPTURE', 'SUCCESS', 'COMPLETED', 'CONFIRMED'],
      true
    );
  }

  /**
   * Server-side authenticated proxy for /download/{receipt|confirmation}/car/:id.
   * Keeps the user's Bearer token out of HTML/browser URLs while supporting both
   * Authorization header and ?token= query authentication on the backend.
   *
   * @param string      $type 'confirmation' or 'receipt'
   * @param string|null $id
   * @return void
   */
  private function stream_car_booking_document(string $type, $id = null): void
  {
    if (!in_array($type, ['confirmation', 'receipt'], true)) {
      redirect(base_url('mybooking?tab=cars'));
      return;
    }

    if (!$this->get_auth_token()) {
      redirect(base_url('login'));
      return;
    }

    $bookingId = trim((string) ($id ?? $this->uri->segment(3) ?? ''));
    if ($bookingId === '' || !preg_match('/^[a-zA-Z0-9_\-]+$/', $bookingId)) {
      $this->session->set_flashdata('mybooking_error', 'Invalid car booking ID.');
      redirect(base_url('mybooking?tab=cars'));
      return;
    }

    $detailRedirect = base_url('car_rental/booking_details/' . rawurlencode($bookingId));

    $lookup = $this->fetch_car_booking_by_id($bookingId);
    if ($lookup['error'] !== null) {
      $this->session->set_flashdata('car_detail_error', $lookup['error']);
      redirect($detailRedirect);
      return;
    }

    $booking = $lookup['booking'];
    if (!is_object($booking)) {
      $this->session->set_flashdata('mybooking_error', 'Car rental booking was not found.');
      redirect(base_url('mybooking?tab=cars'));
      return;
    }

    if (!$this->is_car_booking_paid($booking)) {
      $this->session->set_flashdata('car_detail_error', 'PDF documents are only available for paid car rental bookings.');
      redirect($detailRedirect);
      return;
    }

    $origin = $this->get_api_origin();
    if ($origin === '') {
      $this->session->set_flashdata('car_detail_error', 'Download service URL is not configured.');
      redirect($detailRedirect);
      return;
    }

    $endpointUrl = $origin . '/download/' . $type . '/car/' . rawurlencode($bookingId);
    $label = $type === 'receipt' ? 'receipt' : 'booking confirmation';

    $res = $this->apiclient->download_file($endpointUrl, false);
    if (in_array((int) ($res['http_code'] ?? 0), [401, 403], true)) {
      $res = $this->apiclient->download_file($endpointUrl, true);
    }

    if (!empty($res['error'])) {
      $this->session->set_flashdata('car_detail_error', 'Unable to connect to the download service. Please try again later.');
      redirect($detailRedirect);
      return;
    }

    $httpCode = (int) ($res['http_code'] ?? 0);
    $contentType = (string) ($res['content_type'] ?? '');
    $body = (string) ($res['body'] ?? '');

    if (in_array($httpCode, [301, 302, 303, 307, 308], true) && !empty($res['location'])) {
      $redirectUrl = $this->normalize_document_url((string) $res['location'], false);
      if ($redirectUrl !== '') {
        redirect($redirectUrl);
        return;
      }
    }

    if ($httpCode !== 200) {
      $decodedErr = json_decode($body);
      $errDetail = is_object($decodedErr) ? $this->extract_api_error($decodedErr) : ('HTTP ' . $httpCode);
      log_message('error', 'Car ' . $type . ' download failed for booking #' . $bookingId . ': ' . $errDetail);
      $this->session->set_flashdata('car_detail_error', 'Unable to download ' . $label . ' PDF (' . $errDetail . ').');
      redirect($detailRedirect);
      return;
    }

    // Handle JSON responses (either an error object or a JSON wrapper containing a PDF URL)
    $trimmedBody = ltrim($body);
    if (stripos($contentType, 'application/json') !== false || ($trimmedBody !== '' && $trimmedBody[0] === '{')) {
      $decoded = json_decode($body);
      if (is_object($decoded)) {
        $docUrl = $this->extract_url_from_value($decoded, false);
        if ($docUrl === '') {
          $docUrl = $this->find_document_url_by_keys($decoded, [$type, 'url', 'file', 'pdf', 'download_url', 'link', 'data']);
        }
        if ($docUrl !== '' && !$this->is_non_document_url($docUrl)) {
          redirect($docUrl);
          return;
        }

        $errMsg = $this->extract_api_error($decoded);
        log_message('error', 'Car ' . $type . ' JSON error for booking #' . $bookingId . ': ' . $errMsg);
        $this->session->set_flashdata('car_detail_error', 'Unable to download ' . $label . ' PDF: ' . $errMsg);
        redirect($detailRedirect);
        return;
      }
    }

    $isPdfSignature = strncmp($body, '%PDF-', 5) === 0;
    if ($body === '' || (stripos($contentType, 'text/html') !== false && !$isPdfSignature)) {
      log_message('error', 'Car ' . $type . ' returned empty or non-PDF HTML body for booking #' . $bookingId);
      $this->session->set_flashdata('car_detail_error', 'The ' . $label . ' file is not available right now. Please try again later.');
      redirect($detailRedirect);
      return;
    }

    $defaultFilename = 'car-booking-' . $type . '-' . $bookingId . '.pdf';
    $filename = $this->extract_download_filename((string) ($res['content_disposition'] ?? ''), $defaultFilename);

    $mimeType = 'application/pdf';
    if (!$isPdfSignature && $contentType !== '' && stripos($contentType, 'application/pdf') === false && stripos($contentType, 'application/octet-stream') === false) {
      $mimeParts = explode(';', $contentType);
      $candidateMime = trim($mimeParts[0]);
      if (preg_match('/^[a-z0-9.\-]+\/[a-z0-9.\-+]+$/i', $candidateMime)) {
        $mimeType = $candidateMime;
      }
    }

    $this->output
      ->set_status_header(200)
      ->set_header('Content-Type: ' . $mimeType)
      ->set_header('Content-Disposition: attachment; filename="' . $filename . '"')
      ->set_header('Content-Length: ' . strlen($body))
      ->set_header('X-Content-Type-Options: nosniff')
      ->set_header('Cache-Control: private, no-store, max-age=0')
      ->set_output($body);
  }

  /**
   * Handle 502 "Driver not available." during car detail / price checks by flashing
   * driver availability context and redirecting back to the car search page so the
   * Driver Availability modal is displayed cleanly.
   *
   * @param mixed  $response
   * @param mixed  $idCar
   * @param int    $mode
   * @param string $dateStart
   * @param string $dateEnd
   * @param array  $searchParams
   * @return void
   */
  private function handle_display_price_driver_unavailable($response, $idCar, int $mode, string $dateStart, string $dateEnd, array $searchParams): void
  {
    log_message('info', 'Car_rental::display_price driver unavailable (id_car=' . $idCar . ', mode=' . $mode . '): ' . json_encode($response));

    $carName = '';
    $previousSelected = $this->session->userdata('car_selected');
    if (
      is_array($previousSelected)
      && isset($previousSelected['id_car'], $previousSelected['car_info'])
      && (string) $previousSelected['id_car'] === (string) $idCar
      && is_object($previousSelected['car_info'])
    ) {
      $carName = (string) ($previousSelected['car_info']->car_name ?? '');
    }

    $this->session->set_flashdata('driver_unavailable', [
      'car_name'   => $carName,
      'date_start' => $dateStart,
      'date_end'   => $dateEnd,
      'mode'       => $mode,
      'message'    => $this->extract_api_error($response),
    ]);

    $redirectParams = $searchParams;
    $redirectParams['mode'] = $mode;
    $redirectParams['date_start'] = $dateStart;
    $redirectParams['date_end'] = $dateEnd;
    if ($mode === 3) {
      $redirectParams['airport_date_start'] = $dateStart;
    }

    redirect(base_url('car_rental/search?' . http_build_query($redirectParams)));
  }

  /**
   * Determine whether an API response represents HTTP 401 Unauthorized.
   *
   * @param mixed $response
   * @return bool
   */
  private function is_unauthorized_api_response($response): bool
  {
    if (!is_object($response)) {
      return false;
    }

    if (isset($response->http_code) && (int) $response->http_code === 401) {
      return true;
    }

    return isset($response->status) && is_numeric($response->status) && (int) $response->status === 401;
  }

  /**
   * Determine whether an API response indicates an error or transport failure.
   *
   * @param mixed $response
   * @return bool
   */
  private function is_failed_api_response($response): bool
  {
    if (!is_object($response)) {
      return true;
    }

    if (isset($response->http_code) && (int) $response->http_code >= 400) {
      return true;
    }

    if (isset($response->status)) {
      if ($response->status === false || $response->status === 0 || $response->status === '0') {
        return true;
      }
      if (is_numeric($response->status) && (int) $response->status >= 400) {
        return true;
      }
    }

    return false;
  }

  /**
   * Extract and sanitize a safe attachment filename from an upstream Content-Disposition header.
   *
   * @param string $contentDisposition
   * @param string $defaultFilename
   * @return string
   */
  private function extract_download_filename(string $contentDisposition, string $defaultFilename): string
  {
    if ($contentDisposition !== '' && preg_match('/filename\*?=(?:UTF-8\'\')?["\']?([^"\';\r\n]+)["\']?/i', $contentDisposition, $m)) {
      $rawName = rawurldecode(trim($m[1]));
      $baseName = basename(str_replace('\\', '/', $rawName));
      $safeName = preg_replace('/[^a-zA-Z0-9._\- ]+/', '_', $baseName);
      $safeName = trim((string) $safeName, " ._-");
      if ($safeName !== '') {
        if (!preg_match('/\.pdf$/i', $safeName)) {
          $safeName .= '.pdf';
        }
        return $safeName;
      }
    }

    return $defaultFilename;
  }
}
