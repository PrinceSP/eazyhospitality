<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mybooking extends CI_Controller {

	public function index()
{
    $api_url = $this->config->item('api_url');
    $url = $api_url . "booking/list";

    $ch = curl_init($url);

    // Set cURL options
    curl_setopt_array($ch, [
	    CURLOPT_SSL_VERIFYPEER => 0,
	    CURLOPT_CUSTOMREQUEST => "GET",
	    CURLOPT_POST => 0,
	    CURLOPT_RETURNTRANSFER => true,
	    CURLOPT_FOLLOWLOCATION => true,
    ]);

    // Set Authorization header using token from session
    $token = $this->session->userdata('token');
    if (!empty($token)) {
      curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $token]);
    }

    $resultJson = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    // Decode the JSON result
    $resultArray = json_decode($resultJson);
    // Prepare data for the view
    $data['room'] = $resultArray->data;
    $data['content'] = $this->load->view("view_mybooking", $data, TRUE);
    // Load the template view
    $this->load->view("template", $data);
	}


	public function booking_details() {
    $bookingDetails_session = $this->session->userdata();
    $api_url = $this->config->item('api_url');
    $details = $bookingDetails_session['reschedule'];

    $url = $api_url . "booking/".$details->id."/detail";

    $ch = curl_init($url);

    // Set cURL options
    curl_setopt_array($ch, [
      CURLOPT_SSL_VERIFYPEER => 0,
      CURLOPT_CUSTOMREQUEST => "GET",
      CURLOPT_POST => 0,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_FOLLOWLOCATION => true,
    ]);

    // Set Authorization header if token is available
    $token = $this->session->userdata('token');
    if (!empty($token)) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $token]);
    }
    $resultJson = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $resultArray = json_decode($resultJson);

    $data['bookingDetails'] = $details;
    $data['room'] = $resultArray->data;
    $data['content'] = $this->load->view("view_booking_details", $data, TRUE);
    $this->load->view("template", $data);
	}
}
