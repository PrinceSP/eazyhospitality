<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Car_rental extends CI_Controller{
  public function __construct()
  {
    parent::__construct();
    $this->config->load('book_config');
  }

  public function index()
  {
    $data['mode'] = $this->input->get('mode') ?? 2;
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
    $mode = $this->input->get('mode') ?? 2;

    $params = [
      'mode' => $mode,
      'date_start' => $this->input->get('date_start'),
      'date_end' => $this->input->get('date_end'),
      'pickup_lat' => $this->input->get('pickup_lat'),
      'pickup_long' => $this->input->get('pickup_long'),
      'pickup_name' => $this->input->get('pickup_name'),
      'pickup_detail' => $this->input->get('pickup_detail')
    ];

    // Store search params in session for subsequent steps
    $this->session->set_userdata('car_search_params', $params);

    // Corrected: Use get_car to get the list of available vehicles
    $response = $this->apiclient->get("booking_car/get_car", $params);
    $data['cars'] = $response->data ?? [];
    
    $data['search_params'] = $params;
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
    $mode = $this->input->get('mode') ?? 2;
    $driver = ($mode == 3) ? 0 : 1;

    $params = [
      'mode' => $mode,
      'date_start' => $this->input->get('date_start'),
      'date_end' => $this->input->get('date_end'),
      'id_car' => $id_car,
      'driver' => $driver
    ];

    // Corrected: Use display_price to get the specific price calculation for a car (backend-calculated)
    $priceResponse = $this->apiclient->get("booking_car/display_price", $params);
    $data['price_data'] = $priceResponse->data ?? null;

    // Fetch catalog to get car info (name, etc.)
    $searchParams = $this->session->userdata('car_search_params') ?? $this->input->get();
    $catalogResponse = $this->apiclient->get("booking_car/get_car", [
      'mode' => $mode,
      'date_start' => $params['date_start'],
      'date_end' => $params['date_end'],
      'pickup_lat' => $searchParams['pickup_lat'] ?? 0,
      'pickup_long' => $searchParams['pickup_long'] ?? 0,
      'pickup_name' => $searchParams['pickup_name'] ?? '',
      'pickup_detail' => $searchParams['pickup_detail'] ?? ''
    ]);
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

    $data['search_params'] = $this->input->get();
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

  /**
   * Booking Step 1: Contact details + Rent details form
   * Requires user to be logged in.
   */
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
      $this->session->set_userdata('car_booking_details', $this->input->post());
      redirect(base_url('car_rental/booking_step2'));
      return;
    }

    // GET: show form
    $data['selected'] = $selected;
    $data['mode'] = $selected['mode'];
    $data['google_maps_api_key'] = $this->config->item('google_maps_api_key');
    $data['content'] = $this->load->view("car_booking_step1", $data, TRUE);
    $this->load->view("withoutfoothead", $data);
  }

  /**
   * Booking Step 2: Review page (read-only summary)
   * Requires user to be logged in.
   */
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

  /**
   * Car Payment Methods page
   * Displays payment method selection with backend-calculated price breakdown
   */
  public function car_payment_methods()
  {
    $paymentData = $this->session->userdata('car_payment_data');
    if (!$paymentData) {
      redirect(base_url('car_rental'));
    }

    $data['payment'] = $paymentData;
    $data['content'] = $this->load->view("car_payment_methods", $data, TRUE);
    $this->load->view("withoutfoothead", $data);
  }

  /**
   * Create booking and process payment
   * Reads all data from session (set during step1 → step2 flow)
   */
  public function create()
  {
    $method = $this->input->get('method');
    $paymentData = $this->session->userdata('car_payment_data');

    if (!$paymentData) {
      redirect(base_url('car_rental'));
    }

    $selected = $paymentData['selected'];
    $details  = $paymentData['details'];

    // Build booking payload from session data
    $bookingData = [
      "mode"                => $selected['mode'],
      "date_start"          => $selected['search_params']['date_start'],
      "date_end"            => $selected['search_params']['date_end'],
      "id_car"              => $selected['id_car'],
      "driver"              => $selected['driver'],
      "id_ktp_guest"        => $details['id_ktp_guest'] ?? '',
      "customer_name_guest" => $details['customer_name_guest'],
      "email_guest"         => $details['email_guest'],
      "phone_guest"         => $details['phone_guest'],
      "time"                => $details['pickup_time'] ?? '10:00',
      "pickup_lat"          => $selected['search_params']['pickup_lat'] ?? 0,
      "pickup_long"         => $selected['search_params']['pickup_long'] ?? 0,
      "pickup_name"         => $details['pickup_name'] ?? $selected['search_params']['pickup_name'],
      "pickup_detail"       => $details['pickup_detail'] ?? $selected['search_params']['pickup_detail'],
      "dropoff_lat"         => $details['dropoff_lat'] ?? $selected['search_params']['pickup_lat'] ?? 0,
      "dropoff_long"        => $details['dropoff_long'] ?? $selected['search_params']['pickup_long'] ?? 0,
      "dropoff_name"        => $details['dropoff_name'] ?? '',
      "dropoff_detail"      => $details['dropoff_detail'] ?? '',
      "notes"               => $details['notes'] ?? '',
      "free_night"          => 0
    ];

    // 1. Create Booking
    $bookingResponse = $this->apiclient->post("booking_car/create", $bookingData);
    $booking_id = $bookingResponse->id ?? null;

    if (!$booking_id) {
      show_error("Failed to create car booking: " . ($bookingResponse->message ?? 'Unknown error'));
    }

    // 2. Process Payment
    $paymentPayload = ["id" => $booking_id];
    if ($method) {
      $paymentPayload["method"] = $method;
    }

    $paymentResponse = $this->apiclient->post("booking_car/pay", $paymentPayload);

    if (isset($paymentResponse->payment_page_url)) {
      // Clear car rental session data after successful booking
      $this->session->unset_userdata([
        'car_search_params',
        'car_selected',
        'car_booking_details',
        'car_payment_data'
      ]);
      redirect($paymentResponse->payment_page_url);
    } else {
      show_error("Failed to generate car payment page: " . ($paymentResponse->message ?? 'Unknown error'));
    }
  }
}
?>
