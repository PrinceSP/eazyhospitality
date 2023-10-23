<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Myproperty extends CI_Controller {

	public function index()
	{
		$api_url = $this->config->item('api_url');
		$makeApiRequest = function ($url, $token = '') {
      $ch = curl_init($url);
      curl_setopt_array($ch, [
        CURLOPT_SSL_VERIFYPEER => 0,
        CURLOPT_CUSTOMREQUEST => "GET",
        CURLOPT_POST => 0,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTPHEADER => ($token !== "") ? ['Authorization: Bearer ' . $token] : [],
      ]);
      return json_decode(curl_exec($ch))->data ?? [];
    };

		$data['projectResult'] = $makeApiRequest($api_url."booking/get_project",$this->session->userdata('token'));
		$data['customerResult'] = $makeApiRequest($api_url."customer/property",$this->session->userdata('token'));
		$data['installmentResult'] = $makeApiRequest($api_url."installment/7?id_member=".$this->session->userdata('username'),$this->session->userdata('token'));
		$data['content'] = $this->load->view("view_myproperty", $data, TRUE);
		$this->load->view("template", $data);
	}
}
