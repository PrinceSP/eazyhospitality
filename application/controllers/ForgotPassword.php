<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ForgotPassword extends CI_Controller
{
	public function index()
	{
		$success_message = '';
		$error_message = '';

		if ($this->input->server('REQUEST_METHOD') === 'POST' && $this->input->post('forgotPasswordemail')) {
			$forgotPasswordemail = $this->input->post('forgotPasswordemail');
			$this->session->set_userdata(["requestedEmail" => $forgotPasswordemail]);

			$result = $this->apiclient->put("users/forgot_password/request", ["request" => $forgotPasswordemail]);

			if (isset($result->message) && $result->message === 'OTP sent, check your email') {
				$success_message = 'Password reset information has been sent successfully to the associated email.';
			} else {
				$this->session->set_flashdata("error_message", $result->message ?? "Request failed");
			}
		}

		$data['success_message'] = $success_message;
		$data['content'] = $this->load->view("forgot_password", $data, TRUE);
		$this->load->view("withoutfoothead", $data);
	}

	public function otp()
	{
		$success_message = '';
		$error_message = '';

		$otpArray = [
			$this->input->post('otp1'),
			$this->input->post('otp2'),
			$this->input->post('otp3'),
			$this->input->post('otp4')
		];
		$newPassword = $this->input->post('newPassword');

		if ($newPassword) {
			$result = $this->apiclient->put("users/forgot_password", [
				"otp" => implode('', $otpArray),
				"request" => $this->session->userdata("requestedEmail"),
				"password" => $newPassword
			]);

			if (isset($result->message)) {
				if ($result->message == "Invalid OTP." || $result->message == "OTP not valid") {
					$error_message = "Request not success. OTP is not valid";
				} else {
					$success_message = 'Password successfully reset.';
				}
			}
		}

		$data['success_message'] = $success_message;
		$data['error_message'] = $error_message;
		$data['content'] = $this->load->view("otp", $data, TRUE);
		$this->load->view("withoutfoothead", $data);
	}
}
