<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Myproperty extends CI_Controller {

	public function index()
	{
		$api_url = $this->config->item('api_url');
		$inputPost = $this->input->post();
		$makeApiRequest = function ($url, $token = '') {
      $ch = curl_init($url);
      curl_setopt_array($ch, [
        CURLOPT_SSL_VERIFYPEER => 0,
        CURLOPT_CUSTOMREQUEST => "GET",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTPHEADER => ($token !== "") ? ['Authorization: Bearer ' . $token] : [],
      ]);
      return json_decode(curl_exec($ch))->data ?? [];
    };
		$entrustApi = function ($url, $token = '') {
      $ch = curl_init($url);
      curl_setopt_array($ch, [
        CURLOPT_SSL_VERIFYPEER => 0,
        CURLOPT_CUSTOMREQUEST => "PUT",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTPHEADER => ($token !== "") ? ['Authorization: Bearer ' . $token] : [],
      ]);
      return json_decode(curl_exec($ch)) ?? [];
    };
		$profileAPI = function ($url, $token = '') {
      $ch = curl_init($url);
      curl_setopt_array($ch, [
        CURLOPT_SSL_VERIFYPEER => 0,
        CURLOPT_CUSTOMREQUEST => "GET",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTPHEADER => ($token !== "") ? ['Authorization: Bearer ' . $token] : [],
      ]);
      return json_decode(curl_exec($ch)) ?? [];
    };

		$profileResult = $profileAPI($api_url."users/profile",$this->session->userdata('token'));

		$installmentResult5Data = array($profileResult->lot[0][1],$profileResult->free_lot_used[0][1],$profileResult->lot_entrusted[0][1],$profileResult->free_lot_remaining[0][1]);
		$installmentResult7Data = array($profileResult->lot[1][1],$profileResult->free_lot_used[1][1],$profileResult->lot_entrusted[1][1],$profileResult->free_lot_remaining[1][1]);
		$installmentResult4Data = array($profileResult->lot[2][1],$profileResult->free_lot_used[2][1],$profileResult->lot_entrusted[2][1],$profileResult->free_lot_remaining[2][1]);

		$projectId = isset($inputPost["id_project5"]) ? $inputPost["id_project5"] : (isset($inputPost["id_project4"]) ? $inputPost["id_project4"] : @$inputPost["id_project7"]);
		$inputValue = isset($inputPost["numberInput5"]) ? $inputPost["numberInput5"] : (isset($inputPost["numberInput4"]) ? $inputPost["numberInput4"] : @$inputPost["numberInput7"]);

		$entrustResult = $entrustApi($api_url."lot/entrusted?id_project=".$projectId."&num=".$inputValue,$this->session->userdata('token'));

    print_r($entrustResult);

		if (@$entrustResult->message == "success") {
			header("Refresh:0; url=myproperty?success_entrust");
		}

		$data['installmentResult5'] = $installmentResult5Data;
		$data['installmentResult7'] = $installmentResult7Data;
		$data['installmentResult4'] = $installmentResult4Data;
		$data['projectResult'] = $makeApiRequest($api_url."booking/get_project",$this->session->userdata('token'));
		$data['customerResult'] = $makeApiRequest($api_url."customer/property",$this->session->userdata('token'));
		$data['content'] = $this->load->view("view_myproperty", $data, TRUE);
		$this->load->view("template", $data);
	}
}
