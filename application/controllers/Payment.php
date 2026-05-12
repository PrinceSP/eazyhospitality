<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment extends CI_Controller {

	public function index()
	{
		$method = $this->input->get('method');
		$datapost = $this->session->userdata("datapost");
		$datapost2 = $this->session->userdata("datapost2");
		$guestname = ($datapost2['bookfor'] == 1) ? $this->session->userdata('customer_name') : $datapost2['customer_name'];

		$tgl1 = new DateTime($datapost['start_date']);
		$tgl2 = new DateTime($datapost['end_date']);
		$jarak = $tgl2->diff($tgl1);

		$special_request = [
			"check_in" => @$datapost2['check_in'],
			"check_out" => @$datapost2['check_out'],
			"crib" => @$datapost2['crib'],
			"birthday" => @$datapost2['birthday'],
			"arrive" => @$datapost2['arrive'],
			"honeymoon" => @$datapost2['honeymoon'],
			"closeLift" => @$datapost2['closeLift'],
			"doubleBed" => @$datapost2['doubleBed'],
			"twinBed" => @$datapost2['twinBed']
		];

		$bookingData = [
			"id_room" => $datapost2['roomid'],
			"customer_name" => $guestname,
			"id_ktp" => $this->session->userdata('ktp'),
			"customer_name_guest" => $datapost2['customer_name'],
			"email_guest" => $datapost2['email'],
			"phone_guest" => $datapost2['mobile'],
			"id_ktp_guest" => $datapost2['id_card'],
			"json" => json_encode($special_request),
			"number_day" => $jarak->d,
			"date_start" => $datapost['start_date'],
			"date_end" => $datapost['end_date'],
			"adult" => $datapost['adult'],
			"child" => $datapost['children'],
			"room_count" => $datapost['room_count'],
			"extra_single_bed" => $datapost2['extra_single_bed'] ?? 0,
			"extra_bed" => $datapost2['extra_bed'] ?? 0,
			"free_night" => $datapost2['free_night'] ?? 0,
			"upgrade_to_family_suite" => $datapost2['upgrade_to_family_suite'] ?? 0,
			"breakfast" => $datapost2['breakfast'] ?? 0,
		];

		// 1. Create Booking
		$bookingResponse = $this->apiclient->post("booking/create", $bookingData);
		$booking_id = $bookingResponse->id ?? null;

		if (!$booking_id) {
			show_error("Failed to create booking: " . ($bookingResponse->message ?? 'Unknown error'));
		}

		// 2. Process Payment
		$paymentResponse = $this->apiclient->post("payment/pay/mhi", [
			"id" => $booking_id,
			"method" => $method
		]);

		if (isset($paymentResponse->payment_page_url)) {
			redirect($paymentResponse->payment_page_url);
		} else {
			show_error("Failed to generate payment page: " . ($paymentResponse->message ?? 'Unknown error'));
		}
	}
}
}
