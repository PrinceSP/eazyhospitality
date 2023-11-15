<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {

	public function index()
	{
		$updateValue = $this->input->post();
		// print_r($updateValue);
		// if (@$updateValue["sex"] == NULL) {
		// 	$updateValue = $this->input->get("sex");
		// }
		$api_url = $this->config->item('api_url');
		$profile_url = $api_url."users/profile";
		$memberId_url = $api_url."installment/detail";
		$updateProfile = $api_url."users/edit";

		$makeApiPP = function ($url, $token = '',$data=NULL) {
	    $ch = curl_init($url);
	    $curlOptions = [
        CURLOPT_SSL_VERIFYPEER => 0,
        CURLOPT_CUSTOMREQUEST => "PUT",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
	    ];
	    if ($token !== '') {
        $curlOptions[CURLOPT_HTTPHEADER] = ['Authorization: Bearer ' . $token];
	    }

      $curlOptions[CURLOPT_POST] = 1;
      $curlOptions[CURLOPT_POSTFIELDS] = $data;
	    curl_setopt_array($ch, $curlOptions);
	    return json_decode(curl_exec($ch)) ?? [];
		};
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

		// var_dump($updateValue);
		$successUpdate = $makeApiPP($updateProfile,$this->session->userdata('token'),$updateValue);
		// print_r($successUpdate);
		$data['profile'] = $makeApiRequest($profile_url,$this->session->userdata('token'));
		$data['success'] = $successUpdate;
		$data['member_id'] = $makeApiRequest($memberId_url,$this->session->userdata('token'));
		$data['content'] = $this->load->view("view_profile", $data, TRUE);
		$this->load->view("template", $data);
	}
}
