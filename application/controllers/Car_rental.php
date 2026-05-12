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
      'mode' => 2, // Default mode
      'date_start' => $this->input->get('date_start'),
      'date_end' => $this->input->get('date_end'),
      'pickup_lat' => $this->input->get('pickup_lat'),
      'pickup_long' => $this->input->get('pickup_long'),
      'pickup_name' => $this->input->get('pickup_name'),
      'pickup_detail' => $this->input->get('pickup_detail')
    ];

    $response = $this->apiclient->get("booking_car/get_car", $params);
    $data['cars'] = $response->data ?? [];
    
    // Pass search params back to view to keep form populated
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

    $response = $this->apiclient->get("booking_car/display_price", $params);
    $data['price_data'] = $response->data ?? null;
    $data['search_params'] = $this->input->get();
    $data['id_car'] = $id_car;

    if (!$data['price_data']) {
      show_error("Failed to fetch price details.");
    }

    $data['content'] = $this->load->view("car_detail", $data, TRUE);
    $this->load->view("template", $data);
  }

  public function create()
  {
    $datapost = $this->input->post();
    
    // 1. Create Booking
    $bookingData = [
      "mode" => 2,
      "id_car" => $datapost['id_car'],
      "customer_name" => $datapost['customer_name'],
      "email" => $datapost['email'],
      "phone_number" => $datapost['phone_number'],
      "id_ktp" => $datapost['id_ktp'],
      "date_start" => $datapost['date_start'],
      "date_end" => $datapost['date_end'],
      "pickup_lat" => $datapost['pickup_lat'],
      "pickup_long" => $datapost['pickup_long'],
      "pickup_name" => $datapost['pickup_name'],
      "pickup_detail" => $datapost['pickup_detail'],
      "driver" => $datapost['driver']
    ];

    $bookingResponse = $this->apiclient->post("booking_car/create", $bookingData);
    $booking_id = $bookingResponse->id ?? null;

    if (!$booking_id) {
      show_error("Failed to create car booking: " . ($bookingResponse->message ?? 'Unknown error'));
    }

    // 2. Process Payment
    // We assume the payment method is handled on the car payment page or we need a method param
    $paymentResponse = $this->apiclient->post("booking_car/pay", [
      "id" => $booking_id,
      "method" => 1 // Default method or should be selectable
    ]);

    if (isset($paymentResponse->payment_page_url)) {
      redirect($paymentResponse->payment_page_url);
    } else {
      show_error("Failed to generate car payment page: " . ($paymentResponse->message ?? 'Unknown error'));
    }
  }
}
?>
