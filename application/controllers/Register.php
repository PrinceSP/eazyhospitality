<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Register extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->library('form_validation');
	}

	public function index()
	{
		$data = [];
		if (strtoupper((string) $this->input->method(TRUE)) === 'POST') {
			$this->form_validation->set_rules('id_ktp', 'ID Card / KTP', 'trim|required|min_length[4]|max_length[64]');
			$this->form_validation->set_rules('customer_name', 'Full Name', 'trim|required|max_length[150]');
			$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|max_length[150]');
			$this->form_validation->set_rules('phone_number_1', 'Mobile Phone Number', 'trim|required|min_length[8]|max_length[30]');
			$this->form_validation->set_rules('password', 'Password', 'required|min_length[8]|max_length[128]');
			$this->form_validation->set_rules('repassword', 'Confirm Password', 'required|matches[password]');

			if ($this->form_validation->run() == FALSE) {
				$this->form_validation->set_error_delimiters('<div class="error">', '</div>');
				$data['content'] = $this->load->view("register", $data, TRUE);
			} else {
				$idKtp = trim((string) $this->input->post('id_ktp'));
				$registrationData = [
					"mail_address"   => "-",
					"date_of_birth"  => "-",
					"place_of_birth" => "-",
					"ktp_address"    => "-",
					"id_ktp"         => $idKtp,
					"customer_name"  => trim((string) $this->input->post('customer_name')),
					"email"          => trim((string) $this->input->post('email')),
					"phone_number_1" => trim((string) $this->input->post('phone_number_1')),
					"password"       => (string) $this->input->post('password')
				];

				$result = $this->apiclient->post("users/register", $registrationData);

				if (isset($result->status) && ($result->status == "1" || $result->status === true || $result->status === "true")) {
					$this->session->set_userdata(["request" => $idKtp]);
					$data['content'] = $this->load->view("register_success", [], TRUE);
				} else {
					$this->session->set_flashdata('regpros', 1);
					$data['alert'] = $result->message ?? "Account already exists! Try different data.";
					$data['content'] = $this->load->view("register", $data, TRUE);
				}
			}
		} else {
			$data['content'] = $this->load->view("register", $data, TRUE);
		}
		$this->load->view("template", $data);
	}

	public function aktifasi()
	{
		$data = [];

		if (strtoupper((string) $this->input->method(TRUE)) === 'POST') {
			$otp = trim((string) $this->input->post('otp'));
			$requestId = trim((string) ($this->session->userdata('request') ?? ''));

			$rateBucket = 'reg_otp:' . ($requestId !== '' ? $requestId : (string) $this->input->ip_address());
			if ($requestId === '' || $otp === '') {
				$data['alert'] = "Invalid OTP or expired activation session. Please register again.";
				$data['content'] = $this->load->view("register_success", $data, TRUE);
			} elseif (!$this->is_within_rate_limit($rateBucket, 5, 600)) {
				$data['alert'] = "Too many invalid OTP attempts. Please try again later.";
				$data['content'] = $this->load->view("register_success", $data, TRUE);
			} else {
				$activationData = [
					"otp"     => $otp,
					"request" => $requestId
				];

				$result = $this->apiclient->put("users/register", $activationData);

				if (isset($result->status) && ($result->status == "1" || $result->status === true || $result->status === "true")) {
					$this->clear_rate_limit($rateBucket);
					$this->session->unset_userdata('request');
					$data['content'] = $this->load->view("register_activation", $data, TRUE);
				} else {
					$this->record_rate_limit_attempt($rateBucket, 600);
					$this->session->set_flashdata('regpros', 1);
					$data['alert'] = $result->message ?? "Invalid OTP";
					$data['content'] = $this->load->view("register_success", $data, TRUE);
				}
			}
		} else {
			$data['content'] = $this->load->view("register_success", $data, TRUE);
		}
		$this->load->view("template", $data);
	}
}
