<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment extends MY_Controller {

	public function index()
	{
		if (!$this->session->userdata('token')) {
			redirect(base_url('login'));
			return;
		}

		if (strtoupper((string) $this->input->method(TRUE)) !== 'POST') {
			redirect(base_url('payment_methods'));
			return;
		}

		$method = strtolower(trim((string) $this->input->post('method')));
		$allowedMethods = ['bri', 'bni', 'mandiri', 'permata', 'bsi', 'cimb', 'bjb', 'sampoerna', 'bnc', 'qris', 'cc'];

		if ($method === '' || !in_array($method, $allowedMethods, true)) {
			$this->session->set_flashdata('payment_error', 'Please select a valid payment method before proceeding.');
			redirect(base_url('payment_methods'));
			return;
		}

		$datapost = $this->session->userdata("datapost");
		$datapost2 = $this->session->userdata("datapost2");

		if (!$datapost || !$datapost2) {
			redirect(base_url());
			return;
		}

		$guestname = (($datapost2['bookfor'] ?? 1) == 1) ? $this->session->userdata('customer_name') : ($datapost2['customer_name'] ?? '');

		try {
			$tgl1 = new DateTime((string) ($datapost['start_date'] ?? ''));
			$tgl2 = new DateTime((string) ($datapost['end_date'] ?? ''));
		} catch (Exception $e) {
			redirect(base_url());
			return;
		}
		if ($tgl2 <= $tgl1) {
			show_error('Invalid booking date range. Check-out date must be after check-in date.', 400, 'Invalid Dates');
			return;
		}
		$jarak = $tgl2->diff($tgl1);
		$numberDays = max(1, (int) ($jarak->days ?: $jarak->d));

		$special_request = [
			"check_in"    => $datapost2['check_in'] ?? '',
			"check_out"   => $datapost2['check_out'] ?? '',
			"crib"        => $datapost2['crib'] ?? '',
			"birthday"    => $datapost2['birthday'] ?? '',
			"arrive"      => $datapost2['arrive'] ?? '',
			"honeymoon"   => $datapost2['honeymoon'] ?? '',
			"closeLift"   => $datapost2['closeLift'] ?? '',
			"doubleBed"   => $datapost2['doubleBed'] ?? '',
			"twinBed"     => $datapost2['twinBed'] ?? ''
		];

		$bookingData = [
			"id_room"                 => $datapost2['roomid'] ?? null,
			"customer_name"           => $guestname,
			"id_ktp"                  => $this->session->userdata('ktp'),
			"customer_name_guest"     => $datapost2['customer_name'] ?? '',
			"email_guest"             => $datapost2['email'] ?? '',
			"phone_guest"             => $datapost2['mobile'] ?? '',
			"id_ktp_guest"            => $datapost2['id_card'] ?? '',
			"json"                    => json_encode($special_request),
			"number_day"              => $numberDays,
			"date_start"              => $datapost['start_date'],
			"date_end"                => $datapost['end_date'],
			"adult"                   => max(1, (int) ($datapost['adult'] ?? 1)),
			"child"                   => max(0, (int) ($datapost['children'] ?? 0)),
			"room_count"              => max(1, (int) ($datapost['room_count'] ?? 1)),
			"extra_single_bed"        => max(0, (int) ($datapost2['extra_single_bed'] ?? 0)),
			"extra_bed"               => max(0, (int) ($datapost2['extra_bed'] ?? 0)),
			"free_night"              => max(0, min($numberDays, (int) ($datapost2['free_night'] ?? 0))),
			"upgrade_to_family_suite" => max(0, (int) ($datapost2['upgrade_to_family_suite'] ?? 0)),
			"breakfast"               => max(0, (int) ($datapost2['breakfast'] ?? 0)),
		];

		// 1. Create Booking
		try {
			$bookingResponse = $this->apiclient->post("booking/create", $bookingData);
		} catch (Exception $e) {
			log_message('error', 'Room booking create exception: ' . $e->getMessage());
			show_error('Unable to connect to the booking service. Please try again later.', 500, 'Connection Error');
			return;
		}

		$booking_id = $bookingResponse->id ?? null;

		if (!$booking_id) {
			log_message('error', 'Room booking create failed: ' . json_encode($bookingResponse));
			show_error("Failed to create booking: " . ($bookingResponse->message ?? 'Unknown error'), 500, 'Booking Creation Failed');
			return;
		}

		// 2. Process Payment
		try {
			$paymentResponse = $this->apiclient->post("payment/pay/mhi", [
				"id"     => $booking_id,
				"method" => $method
			]);
		} catch (Exception $e) {
			log_message('error', 'Room booking pay exception: ' . $e->getMessage());
			show_error('Unable to connect to the payment service. Please try again later.', 500, 'Connection Error');
			return;
		}

		$paymentUrl = $this->extract_payment_url($paymentResponse);
		if ($paymentUrl !== null) {
			// Clear room booking session data after successful payment
			$this->session->unset_userdata(['datapost', 'datapost2', 'payment_data']);
			redirect($paymentUrl);
		} else {
			log_message('error', 'Room booking pay failed: ' . json_encode($paymentResponse));
			show_error("Failed to generate payment page: " . $this->extract_api_error($paymentResponse), 500, 'Payment Processing Failed');
		}
	}

	public function change_method()
	{
		if (!$this->session->userdata('token')) {
			redirect(base_url('login'));
			return;
		}

		if (strtoupper((string) $this->input->method(TRUE)) !== 'POST') {
			redirect(base_url('mybooking'));
			return;
		}

		$bookingId = trim((string) $this->input->post('booking_id'));
		$method = strtolower(trim((string) $this->input->post('method')));

		if ($bookingId === '') {
			$this->session->set_flashdata('mybooking_error', 'Booking ID is required to change the payment method.');
			redirect(base_url('mybooking'));
			return;
		}

		$allowedMethods = ['bri', 'bni', 'mandiri', 'permata', 'bsi', 'cimb', 'bjb', 'sampoerna', 'bnc', 'qris', 'cc'];
		if ($method === '' || !in_array($method, $allowedMethods, true)) {
			$this->session->set_flashdata('payment_error', 'Please select a valid payment method before proceeding.');
			redirect(base_url('payment_methods/pending/' . rawurlencode($bookingId)));
			return;
		}

		// Verify ownership and that the booking is still pending before regenerating payment
		try {
			$listResponse = $this->apiclient->get("booking/list");
		} catch (Exception $e) {
			log_message('error', 'Change room payment method list check exception: ' . $e->getMessage());
			$this->session->set_flashdata('payment_error', 'Unable to connect to the booking service. Please try again later.');
			redirect(base_url('payment_methods/pending/' . rawurlencode($bookingId)));
			return;
		}

		if (isset($listResponse->status) && $listResponse->status == 0) {
			log_message('error', 'Change room payment method list check error: ' . $this->extract_api_error($listResponse));
			$this->session->set_flashdata('payment_error', 'Failed to verify booking status: ' . $this->extract_api_error($listResponse));
			redirect(base_url('payment_methods/pending/' . rawurlencode($bookingId)));
			return;
		}

		$matchedBooking = null;
		$bookings = $listResponse->data ?? [];
		if (is_array($bookings)) {
			foreach ($bookings as $item) {
				if (is_object($item) && isset($item->id) && (string) $item->id === $bookingId) {
					$matchedBooking = $item;
					break;
				}
			}
		}

		if (!$matchedBooking || !$this->is_room_booking_pending($matchedBooking)) {
			$this->session->set_flashdata('mybooking_error', 'This booking is no longer pending and its payment method cannot be changed.');
			redirect(base_url('mybooking'));
			return;
		}

		// Re-initiate payment using the existing booking ID and newly chosen payment method
		try {
			$paymentResponse = $this->apiclient->post("payment/pay/mhi", [
				"id"     => $bookingId,
				"method" => $method
			]);
		} catch (Exception $e) {
			log_message('error', 'Change room payment method pay exception: ' . $e->getMessage());
			$this->session->set_flashdata('payment_error', 'Unable to connect to the payment service. Please try again later.');
			redirect(base_url('payment_methods/pending/' . rawurlencode($bookingId)));
			return;
		}

		$paymentUrl = $this->extract_payment_url($paymentResponse);
		if ($paymentUrl !== null) {
			redirect($paymentUrl);
			return;
		}

		log_message('error', 'Change room payment method pay failed: ' . json_encode($paymentResponse));
		$this->session->set_flashdata('payment_error', 'Failed to generate payment page: ' . $this->extract_api_error($paymentResponse));
		redirect(base_url('payment_methods/pending/' . rawurlencode($bookingId)));
	}
}
