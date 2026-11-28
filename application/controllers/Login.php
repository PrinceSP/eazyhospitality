<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends MY_Controller {
	public function __construct() {
      parent::__construct();
  }
	public function index()
	{
		$referer = $this->input->server('HTTP_REFERER') ?: '';
		if ($referer) {
			$this->session->set_userdata('previous_page', $referer);
		}
		$data['content'] = $this->load->view("login",[],TRUE);
		$this->load->view("template",$data);
	}
	function logpros()
	{
		$datapost = $this->input->post();
		$loginData = array("email" => $datapost['email'], "password" => $datapost['password']);
		
		// 1. Perform Login
		$loginResponse = $this->apiclient->patch("users/login", $loginData);

		if (isset($loginResponse->status) && $loginResponse->status == "1") {
			// 2. Set token in session so subsequent ApiClient calls can use it
			$this->session->set_userdata('token', $loginResponse->token);

			// 3. Fetch Profile
			$profileResponse = $this->apiclient->get("users/profile");
			$datares = $profileResponse->data ?? null;

			if ($datares) {
				$this->session->set_userdata([
					"username" => $datares->username ?? '',
					"customer_name" => $datares->customer_name ?? '',
					"ktp" => $datares->id_ktp ?? '',
					"email" => $datares->email ?? '',
					"phone_number" => $datares->phone_number_1 ?? '',
					"lot" => $profileResponse->lot ?? 0,
					"lot_entrusted" => $profileResponse->lot_entrusted ?? 0,
					"free_lot_total" => $profileResponse->free_lot_total ?? 0,
					"free_lot_used" => $profileResponse->free_lot_used ?? 0,
					"free_lot_remaining" => $profileResponse->free_lot_remaining ?? 0,
					"tnc" => $datares->tnc ?? 0
				]);
			}

			$previousPage = $this->session->userdata('previous_page');
			$truest = $previousPage == base_url("cek/room");
			if ($previousPage==TRUE && $truest == 1) {
				$this->session->unset_userdata('previous_page');
				redirect(base_url());
			} elseif ($previousPage==TRUE && ($previousPage != base_url("/register/aktifasi") && $previousPage != base_url("/register") && $previousPage != base_url("/non_member") && $previousPage != base_url("/login") && $previousPage != base_url("/forgotpassword") && $previousPage != base_url("/forgotpassword/otp"))) {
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
			redirect("login");
		}
	}
	function logout()
	{
		$this->session->sess_destroy();
		redirect(site_url());
	}
}
