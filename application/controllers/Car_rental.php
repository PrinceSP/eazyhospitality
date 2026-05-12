<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Car_rental extends CI_Controller{
  public function index()
  {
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
    $params = [
      'mode' => 2,
      'date_start' => $this->input->get('date_start'),
      'date_end' => $this->input->get('date_end'),
      'pickup_lat' => $this->input->get('pickup_lat'),
      'pickup_long' => $this->input->get('pickup_long'),
      'pickup_name' => $this->input->get('pickup_name'),
      'pickup_detail' => $this->input->get('pickup_detail')
    ];

    // Corrected: Use get_car to get the list of available vehicles
    $response = $this->apiclient->get("booking_car/get_car", $params);
    $data['cars'] = $response->data ?? [];
    
    $data['search_params'] = $params;
    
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
    $params = [
      'mode' => 2,
      'date_start' => $this->input->get('date_start'),
      'date_end' => $this->input->get('date_end'),
      'id_car' => $id_car,
      'driver' => $this->input->get('driver') ?? 1
    ];

    // Corrected: Use display_price to get the specific price calculation for a car
    $priceResponse = $this->apiclient->get("booking_car/display_price", $params);
    $data['price_data'] = $priceResponse->data ?? null;

    // Fetch catalog to get car info (name, etc.)
    $catalogResponse = $this->apiclient->get("booking_car/get_car", $params);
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

    if (!$data['price_data'] || !$data['car_info']) {
      show_error("Failed to fetch car details or price calculation.");
    }

    $data['content'] = $this->load->view("car_detail", $data, TRUE);
    $this->load->view("template", $data);
  }

  public function create()
  {
    $datapost = $this->input->post();
    
    // 1. Create Booking (using exact parameter names from request spec)
    $bookingData = [
      "mode" => 2,
      "date_start" => $datapost['date_start'],
      "date_end" => $datapost['date_end'],
      "id_car" => $datapost['id_car'],
      "driver" => $datapost['driver'],
      "id_ktp_guest" => $datapost['id_ktp_guest'],
      "customer_name_guest" => $datapost['customer_name_guest'],
      "email_guest" => $datapost['email_guest'],
      "phone_guest" => $datapost['phone_guest'],
      "time" => $datapost['time'] ?? '14:00',
      "pickup_lat" => $datapost['pickup_lat'],
      "pickup_long" => $datapost['pickup_long'],
      "pickup_name" => $datapost['pickup_name'],
      "pickup_detail" => $datapost['pickup_detail'],
      "dropoff_lat" => $datapost['dropoff_lat'] ?? $datapost['pickup_lat'],
      "dropoff_long" => $datapost['dropoff_long'] ?? $datapost['pickup_long'],
      "dropoff_name" => $datapost['dropoff_name'] ?? $datapost['pickup_name'],
      "dropoff_detail" => $datapost['dropoff_detail'] ?? $datapost['pickup_detail'],
      "notes" => $datapost['notes'] ?? '',
      "free_night" => 0
    ];

    $bookingResponse = $this->apiclient->post("booking_car/create", $bookingData);
    $booking_id = $bookingResponse->id ?? null;

    if (!$booking_id) {
      show_error("Failed to create car booking: " . ($bookingResponse->message ?? 'Unknown error'));
    }

    // 2. Process Payment
    $paymentResponse = $this->apiclient->post("booking_car/pay", [
      "id" => $booking_id
    ]);

    if (isset($paymentResponse->payment_page_url)) {
      redirect($paymentResponse->payment_page_url);
    } else {
      show_error("Failed to generate car payment page: " . ($paymentResponse->message ?? 'Unknown error'));
    }
  }
}
?>
