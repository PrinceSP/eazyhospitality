<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Register extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('loginen');
        $this->load->library('form_validation');
        $this->load->helper('security');
    }
	public function index()
	{
		$data = NULL;
		$datapost = $this->input->post();
		if (count($datapost) > 0) {
			$this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[8]|xss_clean');
			$this->form_validation->set_rules('repassword', 'Confirm Password', 'trim|required|matches[password]|xss_clean');

			if ($this->form_validation->run() == FALSE) {
				$this->form_validation->set_error_delimiters('<div class="error">', '</div>');
			} else {
				$registrationData = [
					"mail_address" => "-",
					"date_of_birth" => "-",
					"place_of_birth" => "-",
					"ktp_address" => "-",
					"id_ktp" => $datapost['id_ktp'],
					"customer_name" => $datapost['customer_name'],
					"email" => $datapost['email'],
					"phone_number_1" => $datapost['phone_number_1'],
					"password" => $datapost['password']
				];

				$result = $this->apiclient->post("users/register", $registrationData);

				if (isset($result->status) && ($result->status == "1" || $result->status == "true")) {
					$this->session->set_userdata(["request" => $datapost['id_ktp']]);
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
		$data = NULL;
		$datapost = $this->input->post();

		if (count($datapost) > 0) {
			$activationData = [
				"otp" => $datapost['otp'],
				"request" => $this->session->userdata('request')
			];

			$result = $this->apiclient->put("users/register", $activationData);

			if (isset($result->status) && ($result->status == "1" || $result->status == "true")) {
				$data['content'] = $this->load->view("register_activation", $data, TRUE);
			} else {
				$this->session->set_flashdata('regpros', 1);
				$data['alert'] = $result->message ?? "Invalid OTP";
				$data['content'] = $this->load->view("register_success", $data, TRUE);
			}
		} else {
			$data['content'] = $this->load->view("register_success", $data, TRUE);
		}
		$this->load->view("template", $data);
	}
}
}
