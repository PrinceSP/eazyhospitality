<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mybooking extends CI_Controller {

	public function index()
	{

		$api_url = $this->config->item('api_url');
		$url = $api_url."booking/list";

		$ch=curl_init($url);

		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
		curl_setopt($ch, CURLOPT_POST, 0);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.$this->session->userdata('token')));

		$resultJson = curl_exec($ch);
		$httpCode = curl_getinfo($ch);
		curl_close($ch);

		$resultArray = json_decode($resultJson);
		$datares = $resultArray->data;
//		print "<pre>";	print_r($resultArray);	print "</pre>";

/*print "<pre>";	print_r($this->session->userdata());	print "</pre><hr/>";
print "<pre>";	print_r($resultArray);	print "</pre>";
*/
		$data['room'] = $datares;
		$data['content'] = $this->load->view("view_mybooking", $data, TRUE);
		$this->load->view("template", $data);


	}

}
