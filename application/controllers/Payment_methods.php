<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Payment_methods extends MY_Controller
{
  public function index()
  {
    if (!$this->get_auth_token()) {
      redirect(base_url('login'));
      return;
    }

    $paymentData = $this->session->userdata('payment_data');

    if (!$paymentData) {
      redirect(base_url());
      return;
    }

    $data['is_pending'] = false;
    $data['payment'] = $paymentData;
    $data['payment_error'] = $this->session->flashdata('payment_error');
    $data['page_title'] = 'Choose Payment Method | Eazy Hospitality';

    $data['content'] = $this->load->view("payment_methods", $data, TRUE);
    $this->load->view("withoutfoothead", $data);
  }

  /**
   * Display the hotel payment method screen to change the payment method
   * for an existing pending room booking from My Booking.
   *
   * @param string|null $bookingId
   */
  public function pending($bookingId = null)
  {
    if (!$this->session->userdata('token')) {
      redirect(base_url('login'));
      return;
    }

    $bookingId = trim((string) ($bookingId ?? ''));
    if ($bookingId === '') {
      $this->session->set_flashdata('mybooking_error', 'Invalid booking ID.');
      redirect(base_url('mybooking'));
      return;
    }

    try {
      $response = $this->apiclient->get("booking/list");
    } catch (Exception $e) {
      log_message('error', 'Pending room booking fetch exception: ' . $e->getMessage());
      $this->session->set_flashdata('mybooking_error', 'Unable to connect to the booking service. Please try again later.');
      redirect(base_url('mybooking'));
      return;
    }

    if (isset($response->status) && $response->status == 0) {
      log_message('error', 'Pending room booking fetch API error: ' . $this->extract_api_error($response));
      $this->session->set_flashdata('mybooking_error', 'Failed to verify booking details: ' . $this->extract_api_error($response));
      redirect(base_url('mybooking'));
      return;
    }

    $bookings = $response->data ?? [];
    $matchedBooking = null;
    if (is_array($bookings)) {
      foreach ($bookings as $item) {
        if (is_object($item) && isset($item->id) && (string) $item->id === $bookingId) {
          $matchedBooking = $item;
          break;
        }
      }
    }

    if (!$matchedBooking) {
      $this->session->set_flashdata('mybooking_error', 'Pending room booking was not found.');
      redirect(base_url('mybooking'));
      return;
    }

    if (!$this->is_room_booking_pending($matchedBooking)) {
      $this->session->set_flashdata('mybooking_error', 'Payment method can only be changed while a booking is still pending.');
      redirect(base_url('mybooking'));
      return;
    }

    $dateStart = (string) ($matchedBooking->date_start ?? '-');
    $dateEnd = (string) ($matchedBooking->date_end ?? '-');

    $data['is_pending'] = true;
    $data['pending_booking'] = [
      'booking_id'    => (string) $matchedBooking->id,
      'name'          => (string) ($matchedBooking->name ?? 'Hotel Booking'),
      'room_type'     => (string) ($matchedBooking->room_type ?? 'Room'),
      'date_start'    => $dateStart,
      'date_end'      => $dateEnd,
      'nights'        => $this->calculate_booking_duration($dateStart, $dateEnd, 1),
      'customer_name' => (string) ($matchedBooking->customer_name ?? '-'),
      'purchased_on'  => (string) ($matchedBooking->purchased_on ?? '-'),
      'price'         => (float) ($matchedBooking->price ?? 0),
    ];
    $data['payment_error'] = $this->session->flashdata('payment_error');
    $data['page_title'] = 'Change Payment Method | Eazy Hospitality';

    $data['content'] = $this->load->view("payment_methods", $data, TRUE);
    $this->load->view("withoutfoothead", $data);
  }
}