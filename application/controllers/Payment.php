<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment extends CI_Controller {

	public function index()
	{
		$api_url = $this->config->item('api_url');

		$url = $api_url."booking/create";
		
		$datapost = $this->session->userdata("datapost");
		$datapost2 = $this->session->userdata("datapost2");
		$guestname = ($datapost2['bookfor'] == 1) ? $this->session->userdata('customer_name') : $datapost2['customer_name'];

		$tgl1 = new DateTime($datapost['start_date']);
		$tgl2 = new DateTime($datapost['end_date']);
		$jarak = $tgl2->diff($tgl1);

		$data_string = array(
		"id_room" => $datapost2['roomid'],
		"customer_name" => $guestname,
		"id_ktp" => $this->session->userdata('ktp'),
		"number_day" => $jarak->d,
		"date_start" => $datapost['start_date'],
		"date_end" => $datapost['end_date'],
		"adult" => $datapost['guest'],
		"non_smoking" => "1",
		"high_floor" => "1",
		"connection_room" => (isset($datapost['connection_room'])) ? $datapost['connection_room'] : 0,
		"bedtype" => (isset($datapost['bedtype'])) ? $datapost['bedtype'] : 0,
		"notes" => $datapost2['notes'],
		"checkin" => (isset($datapost['checkin'])) ? $datapost['checkin'] : 0,
		"checkout" => (isset($datapost['checkout'])) ? $datapost['checkout'] : 0,
		"extra_bed" => (isset($datapost2['extra_bed'])) ? $datapost2['extra_bed'] : 0,
		"airport_shuttle" => (isset($datapost2['airport_shuttle'])) ? $datapost2['airport_shuttle'] : 0,
		"free_night" => (isset($datapost['free_night'])) ? $datapost['free_night'] : 0,
		"room_count" => $datapost['room_count'],
		"upgrade_to_family_suite" => (isset($datapost2['upgrade_to_family_suite'])) ? $datapost2['upgrade_to_family_suite'] : 0,
		"basic" => (isset($datapost2['basic'])) ? $datapost2['basic'] : 0,
		"basic_with_amenities" => (isset($datapost2['basic_with_amenities'])) ? $datapost2['basic_with_amenities'] : 0,
		"basic_complete" => (isset($datapost2['basic_complete'])) ? $datapost2['basic_complete'] : 0,
		"breakfast" => (isset($datapost2['breakfast'])) ? $datapost2['breakfast'] : 0,
		"laundry" => (isset($datapost2['laundry'])) ? $datapost2['laundry'] : 0,
		"airport_transfer" => (isset($datapost2['airport_transfer'])) ? $datapost2['airport_transfer'] : 0,
		"watersport_package" => (isset($datapost2['watersport_package'])) ? $datapost2['watersport_package'] : 0,
		"flight_number" => (isset($datapost2['flight_number'])) ? $datapost2['flight_number'] : 0,
		"pickup_date" => (isset($datapost2['pickup_date'])) ? $datapost2['pickup_date'] : 0,
		"pickup_time" => "0",
		);
		

/*		$data_string = array(
		"id_room" => $datapost2['roomid'],
		"customer_name" => $guestname,
		"id_ktp" => $this->session->userdata('ktp'),
		"number_day" => $jarak->d,
		"date_start" => $datapost['start_date'],
		"date_end" => $datapost['end_date'],
		"adult" => $datapost['guest'],
		"extra_bed" => 0,
		"free_night" => 0,
		"non_smoking" => 0,
		"high_floor" => 0,
		"connection_room" => 0,
		"bedtype" => 0,
		"notes" => "",
		"checkin" => @$datapost['checkin'],
		"checkout" => @$datapost['checkout'],
		"airport_shuttle" => "0"
		);*/
		

		$ch=curl_init($url);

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

		$booking_id = $resultArray->id;

/*		print "<pre>";	print_r($datapost);	print "</pre>";print "<hr>";
		print "<pre>";	print_r($datapost2);	print "</pre>";print "<hr>";
		print "<pre>";	print_r($data_string);	print "</pre>";print "<hr>";
		print "<pre>";	print_r($resultArray);	print "</pre><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/>";
		die();*/
		
//////////////////////////////////////////// PROSES PAYMENT GET URL /////////////////////////////////////////////////
		$url = $api_url."payment/pay?token=".$this->session->userdata('token');
		$data_string2 = array("id" => $booking_id);

		$ch=curl_init($url);

		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string2);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		if($this->session->userdata('token') != "")
		{
			curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.$this->session->userdata('token')));
		}


		$resultJson = curl_exec($ch);
		$httpCode = curl_getinfo($ch);
		curl_close($ch);

		$resultArray2 = json_decode($resultJson);

/*print "<pre>";	print_r($this->session->userdata());	print "</pre><hr/>";
print "<pre>";	print_r($resultArray2);	print "</pre><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/>"; die();
*/
		redirect($resultArray2->payment_page_url);
//////////////////////////////////////////// END PROSES PAYMENT GET URL /////////////////////////////////////////////////

	
//print "<pre>";	print_r($this->session->userdata());	print "</pre><hr/>";
//print "<pre>";	print_r($resultArray2);	print "</pre><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/>";
/*		$data['content'] = "";
		$this->load->view("template", $data);*/


	}

	function result()
	{
		echo "keren";
	}
}
