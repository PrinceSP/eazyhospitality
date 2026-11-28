<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Car_rental extends MY_Controller {
  public function __construct()
  {
    parent::__construct();
  }

  public function index()
  {
    $data['mode'] = $this->input->get('mode') ?? 1;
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
    $mode = $this->input->get('mode') ?? 1;
    
    $input = $this->input->get();
    if ($mode == 3) {
      if (!empty($input['airport_date_start'])) {
        $input['date_start'] = $input['airport_date_start'];
      }
      $input['date_end'] = $input['date_start'];
    }

    $params = [
      'mode' => $mode,
      'date_start' => $input['date_start'],
      'date_end' => $input['date_end'],
      'pickup_lat' => $input['pickup_lat'] ?? '',
      'pickup_long' => $input['pickup_long'] ?? '',
      'pickup_name' => $input['pickup_name'] ?? '',
      'pickup_detail' => $input['pickup_detail'] ?? ''
    ];

    if ($mode == 3) {
      $params['from'] = $input['from'] ?? $input['airport_from'] ?? $input['pickup_name'] ?? '';
      $params['to'] = $input['to'] ?? $input['airport_to'] ?? $input['pickup_detail'] ?? '';
      if (empty($params['pickup_name'])) $params['pickup_name'] = $params['from'];
      if (empty($params['pickup_detail'])) $params['pickup_detail'] = $params['to'];
    }

    if (!empty($params['date_start']) && (empty($params['date_end']) || $params['date_end'] < $params['date_start'])) {
      $days = $this->input->get('days') ?: 1;
      $params['date_end'] = date('Y-m-d', strtotime($params['date_start'] . ' +' . ($days - 1) . ' days'));
    }

    // Store search params in session for subsequent steps
    $this->session->set_userdata('car_search_params', $input);

    $response = $this->apiclient->get("booking_car/get_car", $params, 60);
    $data['cars'] = $response->data ?? [];
    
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
    $mode = $this->input->get('mode') ?? 1;
    $driver = ($mode == 2) ? 0 : 1;
    $searchParams = $this->session->userdata('car_search_params') ?? $this->input->get();

    $dateStart = $this->input->get('date_start') ?? $searchParams['date_start'] ?? date('Y-m-d');
    if ($mode == 3) {
      $airportDate = $this->input->get('airport_date_start') ?? $searchParams['airport_date_start'] ?? null;
      if ($airportDate) {
          $dateStart = $airportDate;
      }
    }

    $dateEnd = $this->input->get('date_end') ?? $searchParams['date_end'] ?? '';
    
    if ($mode == 3) {
      $dateEnd = $dateStart;
    } else {
      if (empty($dateEnd) || $dateEnd < $dateStart) {
        $days = $this->input->get('days') ?? $searchParams['days'] ?? 1;
        $dateEnd = date('Y-m-d', strtotime($dateStart . ' +' . ($days - 1) . ' days'));
      }
    }

    $params = [
      'mode' => $mode,
      'date_start' => $dateStart,
      'date_end' => $dateEnd,
      'id_car' => $id_car,
      'driver' => $driver
    ];

    if ($mode == 3) {
      $params['from'] = $this->input->get('from') ?? $this->input->get('airport_from') ?? $searchParams['from'] ?? $searchParams['pickup_name'] ?? '';
      $params['to'] = $this->input->get('to') ?? $this->input->get('airport_to') ?? $searchParams['to'] ?? $searchParams['pickup_detail'] ?? '';
      $params['pickup_name'] = $params['from'];
      $params['pickup_detail'] = $params['to'];
    }

    // Corrected: Use display_price to get the specific price calculation for a car (backend-calculated)
    $priceResponse = $this->apiclient->get("booking_car/display_price", $params);
    $data['price_data'] = $priceResponse->data ?? null;

    // Fetch catalog to get car info (name, etc.)
    $catalogParams = [
      'mode' => $mode,
      'date_start' => $dateStart,
      'date_end' => $dateEnd,
      'pickup_lat' => $searchParams['pickup_lat'] ?? 0,
      'pickup_long' => $searchParams['pickup_long'] ?? 0,
      'pickup_name' => $searchParams['pickup_name'] ?? '',
      'pickup_detail' => $searchParams['pickup_detail'] ?? ''
    ];
    if ($mode == 3) {
      $catalogParams['from'] = $params['from'] ?? ($searchParams['from'] ?? $searchParams['pickup_name'] ?? '');
      $catalogParams['to'] = $params['to'] ?? ($searchParams['to'] ?? $searchParams['pickup_detail'] ?? '');
      if (empty($catalogParams['pickup_name'])) $catalogParams['pickup_name'] = $catalogParams['from'];
      if (empty($catalogParams['pickup_detail'])) $catalogParams['pickup_detail'] = $catalogParams['to'];
    }
    $catalogResponse = $this->apiclient->get("booking_car/get_car", $catalogParams, 60);
    $cars = $catalogResponse->data ?? [];
    $data['car_info'] = null;
    if (is_array($cars)) {
        foreach ($cars as $car) {
          if ($car->id == $id_car) {
            $data['car_info'] = $car;
            break;
          }
        }
    }

    $data['search_params'] = array_merge(is_array($searchParams) ? $searchParams : [], $this->input->get() ?: []);
    $data['search_params']['date_start'] = $dateStart;
    $data['search_params']['date_end'] = $dateEnd;
    $data['id_car'] = $id_car;
    $data['mode'] = $mode;
    $data['driver'] = $driver;

    if (!$data['price_data'] || !$data['car_info']) {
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
    $data['page_title'] = 'Choose Payment Method | Eazy Hospitality';
    $data['content'] = $this->load->view("car_payment_methods", $data, TRUE);
    $this->load->view("withoutfoothead", $data);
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

    try {
      $carResponse = $this->apiclient->get("booking_car/list");
    } catch (Exception $e) {
      log_message('error', 'Pending car booking fetch exception: ' . $e->getMessage());
      $this->session->set_flashdata('mybooking_error', 'Unable to connect to the car rental service. Please try again later.');
      redirect(base_url('mybooking?tab=cars'));
      return;
    }

    if (isset($carResponse->status) && $carResponse->status == 0) {
      log_message('error', 'Pending car booking fetch API error: ' . $this->extract_api_error($carResponse));
      $this->session->set_flashdata('mybooking_error', 'Failed to verify car booking details: ' . $this->extract_api_error($carResponse));
      redirect(base_url('mybooking?tab=cars'));
      return;
    }

    $carBookings = $carResponse->data ?? [];
    $matchedCar = null;
    if (is_array($carBookings)) {
      foreach ($carBookings as $item) {
        $itemId = is_object($item) ? (string) ($item->id ?? ($item->id_booking ?? '')) : '';
        if ($itemId !== '' && $itemId === $bookingId) {
          $matchedCar = $item;
          break;
        }
      }
    }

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
    $mode = isset($matchedCar->mode) ? (int) $matchedCar->mode : 1;
    $dateStart = (string) ($matchedCar->date_start ?? '-');
    $dateEnd = (string) ($matchedCar->date_end ?? '-');
    $days = isset($matchedCar->night) && (int) $matchedCar->night > 0
      ? (int) $matchedCar->night
      : (isset($matchedCar->days) && (int) $matchedCar->days > 0
        ? (int) $matchedCar->days
        : ($mode === 3 ? 1 : $this->calculate_booking_duration($dateStart, $dateEnd, 1)));

    $data['is_pending'] = true;
    $data['pending_booking'] = [
      'booking_id'    => (string) ($matchedCar->id ?? $matchedCar->id_booking),
      'car_name'      => (string) ($matchedCar->car_name ?? ($matchedCar->name ?? 'Car Rental')),
      'mode'          => $mode,
      'mode_label'    => $modeLabels[$mode] ?? 'Rent with Driver',
      'date_start'    => $dateStart,
      'date_end'      => $dateEnd,
      'days'          => $days,
      'customer_name' => (string) ($matchedCar->customer_name ?? ($matchedCar->customer_name_guest ?? '-')),
      'price'         => (float) ($matchedCar->price ?? ($matchedCar->total ?? 0)),
    ];
    $data['payment_error'] = $this->session->flashdata('payment_error');
    $data['page_title'] = 'Change Payment Method | Eazy Hospitality';

    $data['content'] = $this->load->view("car_payment_methods", $data, TRUE);
    $this->load->view("withoutfoothead", $data);
  }
}
