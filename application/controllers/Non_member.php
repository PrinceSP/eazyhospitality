<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Non_member extends CI_Controller {
	public function __construct() {
      parent::__construct();
      $this->load->library('session');
  }
	public function index()
	{
		$this->session->set_userdata('previous_page', $_SERVER['HTTP_REFERER']);
		$this->load->view("template",$this->load->view("view_non_member"));
	}
	function lognonmember()
	{
		$datapost = $this->input->post();
		$api_url = $this->config->item('api_url');

		$url = $api_url."users/login";
		$data_string = array("email" => $datapost['email'], "password" => $datapost['password'], "non_member" => "1");
		$ch=curl_init($url);

		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PATCH");
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

		$resultJson = curl_exec($ch);
		$httpCode = curl_getinfo($ch);
		$result = json_decode($resultJson);

		curl_close($ch);

		$status = $result->status;
		if($status == "1")
		{
			$url = $api_url."users/profile";
			$ch=curl_init($url);

			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
			curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.$result->token));

			$resultJson = curl_exec($ch);
			$httpCode = curl_getinfo($ch);
			curl_close($ch);

			$resultArray = json_decode($resultJson);
			$datares = $resultArray->data;

			$this->session->set_userdata(array("username" => $datares->username));
			$this->session->set_userdata(array("customer_name" => $datares->customer_name));
			$this->session->set_userdata(array("ktp" => $datares->id_ktp));
			$this->session->set_userdata(array("email" => $datares->email));
			$this->session->set_userdata(array("token" => $result->token));
			$this->session->set_userdata(array("lot" => $resultArray->lot));
			$this->session->set_userdata(array("lot_entrusted" => $resultArray->lot_entrusted));
			$this->session->set_userdata(array("free_lot_total" => $resultArray->free_lot_total));
			$this->session->set_userdata(array("free_lot_used" => $resultArray->free_lot_used));
			$this->session->set_userdata(array("free_lot_remaining" => $resultArray->free_lot_remaining));

			$previousPage = $this->session->userdata('previous_page');
			$truest = $previousPage == base_url("cek/room");
			if ($previousPage==TRUE && $truest == 1) {
				$this->session->unset_userdata('previous_page');
				redirect(base_url());
			} elseif ($previousPage==TRUE && ($previousPage != base_url("/register/aktifasi") && $previousPage != base_url("/register") && $previousPage != base_url("/non_member") && $previousPage != base_url("/login"))) {
				$this->session->unset_userdata('previous_page');
		    redirect($previousPage);
			}
			else {
		    redirect(base_url());
			}
		}
		else
		{
			$this->session->set_flashdata('lognonmember', 1);
			redirect($this->agent->referrer());
			// redirect(base_url("/non_member"));
		}
	}
	function logout()
	{
		$this->session->sess_destroy();
		redirect(site_url());
	}
}
