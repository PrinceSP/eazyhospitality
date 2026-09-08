<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Car_payment extends CI_Controller {

	public function index()
	{
		$method = $this->input->get('method');

		if (!$method) {
			show_error('Payment method is required. Please go back and select a payment method.', 400, 'Missing Payment Method');
			return;
		}

		if (!$this->session->userdata('token')) {
			redirect(base_url('login'));
			return;
		}

		$paymentData = $this->session->userdata('car_payment_data');
		if (!$paymentData) {
			redirect(base_url('car_rental'));
			return;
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
			"id_ktp_guest"        => $details['id_ktp_guest'],
			"customer_name_guest" => $details['customer_name_guest'],
			"email_guest"         => $details['email_guest'],
			"phone_guest"         => $details['phone_guest'],
			"time"                => $details['pickup_time'] ?? '10:00',
			"pickup_lat"          => $selected['search_params']['pickup_lat'] ?? 0,
			"pickup_long"         => $selected['search_params']['pickup_long'] ?? 0,
			"pickup_name"         => (!empty($details['pickup_name'])) ? $details['pickup_name'] : ((!empty($selected['search_params']['pickup_name'])) ? $selected['search_params']['pickup_name'] : '-'),
			"pickup_detail"       => (!empty($details['pickup_detail'])) ? $details['pickup_detail'] : ((!empty($details['flight_details'])) ? 'Flight: ' . $details['flight_details'] : ((!empty($selected['search_params']['pickup_detail'])) ? $selected['search_params']['pickup_detail'] : '-')),
			"dropoff_lat"         => $details['dropoff_lat'] ?? $selected['search_params']['pickup_lat'] ?? 0,
			"dropoff_long"        => $details['dropoff_long'] ?? $selected['search_params']['pickup_long'] ?? 0,
			"dropoff_name"        => (!empty($details['dropoff_name'])) ? $details['dropoff_name'] : '-',
			"dropoff_detail"      => (!empty($details['dropoff_detail'])) ? $details['dropoff_detail'] : '-',
			"flight_details"      => (!empty($details['flight_details'])) ? $details['flight_details'] : '',
			"bookfor"             => (!empty($details['bookfor'])) ? $details['bookfor'] : 1,
			"notes"               => ((!empty($details['notes'])) ? $details['notes'] : '') . ((!empty($details['flight_details'])) ? ' [Flight: ' . $details['flight_details'] . ']' : '') . ((!empty($details['bookfor']) && $details['bookfor'] == 2) ? ' [Booking for: Another person]' : ''),
			"free_night"          => 0
		];
		
		if ($selected['mode'] == 3) {
			$bookingData['from'] = (!empty($details['from'])) ? $details['from'] : ((!empty($details['pickup_name'])) ? $details['pickup_name'] : ((!empty($selected['search_params']['from'])) ? $selected['search_params']['from'] : ((!empty($selected['search_params']['pickup_name'])) ? $selected['search_params']['pickup_name'] : '-')));
			$bookingData['to']   = (!empty($details['to'])) ? $details['to'] : ((!empty($details['dropoff_name'])) ? $details['dropoff_name'] : ((!empty($details['pickup_detail'])) ? $details['pickup_detail'] : ((!empty($selected['search_params']['to'])) ? $selected['search_params']['to'] : ((!empty($selected['search_params']['pickup_detail'])) ? $selected['search_params']['pickup_detail'] : '-'))));
		}
		
		// 1. Create Booking
		try {
			$bookingResponse = $this->apiclient->post("booking_car/create", $bookingData);
		} catch (Exception $e) {
			log_message('error', 'Car booking create exception: ' . $e->getMessage());
			show_error('Unable to connect to the booking service. Please try again later.', 500, 'Connection Error');
			return;
		}

		$booking_id = $bookingResponse->id ?? null;

		if (!$booking_id) {
			log_message('error', 'Car booking create failed: ' . json_encode($bookingResponse));
			show_error(
				'Failed to create car booking: ' . ($bookingResponse->message ?? 'Unknown error'),
				500,
				'Booking Creation Failed'
			);
			return;
		}

		// 2. Process Payment via booking_car/pay with booking_id + method
		try {
			$paymentResponse = $this->apiclient->post("booking_car/pay", [
				"id"     => $booking_id,
				"method" => $method
			]);
		} catch (Exception $e) {
			log_message('error', 'Car booking pay exception: ' . $e->getMessage());
			show_error('Unable to connect to the payment service. Please try again later.', 500, 'Connection Error');
			return;
		}

		if (isset($paymentResponse->payment_page_url)) {
			// Clear car rental session data after successful payment
			$this->session->unset_userdata([
				'car_search_params',
				'car_selected',
				'car_booking_details',
				'car_payment_data'
			]);
			redirect($paymentResponse->payment_page_url);
		} else {
			log_message('error', 'Car booking pay failed: ' . json_encode($paymentResponse));
			show_error(
				'Failed to generate payment page: ' . ($paymentResponse->message ?? 'Unknown error'),
				500,
				'Payment Processing Failed'
			);
		}
	}
}

