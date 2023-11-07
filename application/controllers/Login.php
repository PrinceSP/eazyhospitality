<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {
	public function __construct() {
      parent::__construct();
      $this->load->library('session');
  }
	public function index()
	{
		$this->session->set_userdata('previous_page', $_SERVER['HTTP_REFERER']);
		$api_url = $this->config->item('api_url');
		$url = $api_url."booking/get_project";
		$ch=curl_init($url);

		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
		curl_setopt($ch, CURLOPT_POST, 0);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

		$resultJson = curl_exec($ch);
		$httpCode = curl_getinfo($ch);
		curl_close($ch);

		$resultArray = json_decode($resultJson);
		$datares = $resultArray->data;
		$projectid = $this->uri->segment('3');

		$project_data = "";
		for ($i=0; $i < count($datares); $i++)
		{
			if($datares[$i]->id == $projectid)
			{
				$project_data = $datares[$i];
			}
		}
		$data['project'] = $project_data;
		$data['content'] = $this->load->view("view_login", $data, TRUE);
		$this->load->view("template", $data);
	}
	function logpros()
	{
		$datapost = $this->input->post();

		$api_url = $this->config->item('api_url');

		$url = $api_url."users/login";
		$data_string = array("email" => $datapost['email'], "password" => $datapost['password']);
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
			curl_setopt($ch, CURLOPT_POST, 0);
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
			// print_r($previousPage);
			if ($truest == 1) {
				$this->session->unset_userdata('previous_page');
				redirect(base_url());
				// print_r($previousPage);
			}
			elseif ($previousPage==TRUE && ($previousPage != "http://localhost/eazyhospitality/register/aktifasi" && $previousPage != "https://eazyhospitality.com/register/aktifasi")) {
				$this->session->unset_userdata('previous_page');
		    redirect($previousPage);
			}
			else {
		    // If the previous page is not available, you can redirect to a default page
		    redirect(base_url());
			}
		}
		else
		{
			$this->session->set_flashdata('logpros', 1);
			redirect($this->agent->referrer());
		}
	}
	function logout()
	{
		$this->session->sess_destroy();
		redirect(site_url());
	}
}
