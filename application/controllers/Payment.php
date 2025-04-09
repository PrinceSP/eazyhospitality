<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment extends CI_Controller {

	public function index()
	{
		$this->load->helper('url');
		$api_url = $this->config->item('api_url');
		$bookingCreateURL = $api_url."booking/create";
		$datapost = $this->session->userdata("datapost");
		$datapost2 = $this->session->userdata("datapost2");
		$guestname = ($datapost2['bookfor'] == 1) ? $this->session->userdata('customer_name') : $datapost2['customer_name'];

		$tgl1 = new DateTime($datapost['start_date']);
		$tgl2 = new DateTime($datapost['end_date']);
		$jarak = $tgl2->diff($tgl1);
		$special_request = array("check_in"=>@$datapost2['check_in'],
		"check_out"=>@$datapost2['check_out'],
		"crib"=>@$datapost2['crib'],
		"birthday"=>@$datapost2['birthday'],
		"arrive"=>@$datapost2['arrive'],
		"honeymoon"=>@$datapost2['honeymoon'],
		"closeLift"=>@$datapost2['closeLift'],
		"doubleBed"=>@$datapost2['doubleBed'],
		"twinBed"=>@$datapost2['twinBed']);
		$specialRequest = json_encode($special_request);
		$data_string = array(
			"id_room" => $datapost2['roomid'],
			"customer_name" => $guestname,
			"id_ktp" => $this->session->userdata('ktp'),
			"customer_name_guest" => $datapost2['customer_name'],
			"email_guest" => $datapost2['email'],
			"phone_guest" => $datapost2['mobile'],
			"id_ktp_guest" => $datapost2['id_card'],
			"json" => $specialRequest,
			"number_day" => $jarak->d,
			"date_start" => $datapost['start_date'],
			"date_end" => $datapost['end_date'],
			"adult" => $datapost['adult'],
			"child" => $datapost['children'],
			"room_count" => $datapost['room_count'],
			"extra_single_bed" => (isset($datapost2['extra_single_bed'])) ? $datapost2['extra_single_bed'] : 0,
			"extra_bed" => (isset($datapost2['extra_bed'])) ? $datapost2['extra_bed'] : 0,
			"free_night" => (isset($datapost2['free_night'])) ? $datapost2['free_night'] : 0,
			"upgrade_to_family_suite" => (isset($datapost2['upgrade_to_family_suite'])) ? $datapost2['upgrade_to_family_suite'] : 0,
			"breakfast" => (isset($datapost2['breakfast'])) ? $datapost2['breakfast'] : 0,
		);

		$ch=curl_init($bookingCreateURL);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.$this->session->userdata('token')));

		$resultJson = curl_exec($ch);
		$httpCode = curl_getinfo($ch);
		curl_close($ch);
		
		$resultArray = json_decode($resultJson);
		print_r($bookingCreateURL);
		$booking_id = $resultArray->id;

		$paymentURL = $api_url."payment/pay?token=".$this->session->userdata('token');
		$id = array("id" => $booking_id);

		$ch=curl_init($paymentURL);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $id);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.$this->session->userdata('token')));

		$resultJson = curl_exec($ch);
		$httpCode = curl_getinfo($ch);

		curl_close($ch);
		$resultArray2 = json_decode($resultJson);
		print_r($resultArray2);
		redirect($resultArray2->payment_page_url);
	}
}
