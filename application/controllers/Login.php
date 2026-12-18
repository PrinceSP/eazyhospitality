<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends MY_Controller {
	public function __construct() {
		parent::__construct();
	}

	public function index()
	{
		$referer = trim((string) ($this->input->server('HTTP_REFERER') ?: ''));
		if ($referer !== '' && $this->is_safe_internal_url($referer)) {
			$this->session->set_userdata('previous_page', $referer);
		}
		$data['content'] = $this->load->view("login", [], TRUE);
		$this->load->view("template", $data);
	}

	public function logpros()
	{
		if (strtoupper((string) $this->input->method(TRUE)) !== 'POST') {
			redirect(base_url('login'));
			return;
		}

		$email = trim((string) $this->input->post('email'));
		$password = (string) $this->input->post('password');

		if ($email === '' || $password === '') {
			$this->session->set_flashdata('logpros', 1);
			redirect("login");
			return;
		}

		$rateBucket = 'login:' . strtolower($email) . ':' . (string) $this->input->ip_address();
		if (!$this->is_within_rate_limit($rateBucket, 10, 300)) {
			log_message('error', 'Rate limit exceeded for login attempt.');
			$this->session->set_flashdata('logpros', 1);
			redirect("login");
			return;
		}

		$loginData = array("email" => $email, "password" => $password);

		// 1. Perform Login
		$loginResponse = $this->apiclient->patch("users/login", $loginData);

		if (isset($loginResponse->status) && $loginResponse->status == "1" && !empty($loginResponse->token)) {
			$this->clear_rate_limit($rateBucket);

			// Regenerate session ID on authentication to prevent Session Fixation
			$previousPage = (string) ($this->session->userdata('previous_page') ?? '');
			$this->session->sess_regenerate(TRUE);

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

			$this->session->unset_userdata('previous_page');

			$disallowedPaths = [
				base_url('cek/room'),
				base_url('register/aktifasi'),
				base_url('register'),
				base_url('non_member'),
				base_url('login'),
				base_url('forgotpassword'),
				base_url('forgotpassword/otp'),
			];

			$isDisallowed = false;
			foreach ($disallowedPaths as $blocked) {
				if (rtrim($previousPage, '/') === rtrim($blocked, '/')) {
					$isDisallowed = true;
					break;
				}
			}

			if ($previousPage !== '' && !$isDisallowed && $this->is_safe_internal_url($previousPage)) {
				redirect($previousPage);
			} else {
				redirect(base_url());
			}
		} else {
			$this->record_rate_limit_attempt($rateBucket, 300);
			$this->session->set_flashdata('logpros', 1);
			redirect("login");
		}
	}

	public function logout()
	{
		$this->session->sess_destroy();
		redirect(site_url());
	}
}
