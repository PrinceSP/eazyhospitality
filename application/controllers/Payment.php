<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment extends MY_Controller {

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

		$datapost = $this->session->userdata("datapost");
		$datapost2 = $this->session->userdata("datapost2");

		if (!$datapost || !$datapost2) {
			redirect(base_url());
			return;
		}

		$guestname = (($datapost2['bookfor'] ?? 1) == 1) ? $this->session->userdata('customer_name') : ($datapost2['customer_name'] ?? '');

		$tgl1 = new DateTime($datapost['start_date']);
		$tgl2 = new DateTime($datapost['end_date']);
		$jarak = $tgl2->diff($tgl1);
		$numberDays = $jarak->days ?: ($jarak->d ?: 1);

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
			"adult"                   => $datapost['adult'] ?? 1,
			"child"                   => $datapost['children'] ?? 0,
			"room_count"              => $datapost['room_count'] ?? 1,
			"extra_single_bed"        => $datapost2['extra_single_bed'] ?? 0,
			"extra_bed"               => $datapost2['extra_bed'] ?? 0,
			"free_night"              => $datapost2['free_night'] ?? 0,
			"upgrade_to_family_suite" => $datapost2['upgrade_to_family_suite'] ?? 0,
			"breakfast"               => $datapost2['breakfast'] ?? 0,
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

		if (isset($paymentResponse->payment_page_url)) {
			// Clear room booking session data after successful payment
			$this->session->unset_userdata(['datapost', 'datapost2', 'payment_data']);
			redirect($paymentResponse->payment_page_url);
		} else {
			log_message('error', 'Room booking pay failed: ' . json_encode($paymentResponse));
			show_error("Failed to generate payment page: " . ($paymentResponse->message ?? 'Unknown error'), 500, 'Payment Processing Failed');
		}
	}
}
