<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ForgotPassword extends MY_Controller
{
	public function index()
	{
		$success_message = '';

		if (strtoupper((string) $this->input->method(TRUE)) === 'POST') {
			$forgotPasswordemail = trim((string) $this->input->post('forgotPasswordemail'));
			if ($forgotPasswordemail !== '') {
				$rateBucket = 'fp_req:' . strtolower($forgotPasswordemail) . ':' . (string) $this->input->ip_address();
				if (!$this->is_within_rate_limit($rateBucket, 5, 600)) {
					$this->session->set_flashdata("error_message", "Too many password reset requests. Please try again later.");
				} else {
					$this->record_rate_limit_attempt($rateBucket, 600);
					$this->session->set_userdata(["requestedEmail" => $forgotPasswordemail]);

					$result = $this->apiclient->put("users/forgot_password/request", ["request" => $forgotPasswordemail]);

					if (isset($result->message) && $result->message === 'OTP sent, check your email') {
						$success_message = 'Password reset information has been sent successfully to the associated email.';
					} else {
						$this->session->set_flashdata("error_message", $result->message ?? "Request failed");
					}
				}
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

		if (strtoupper((string) $this->input->method(TRUE)) === 'POST') {
			$otpArray = [
				trim((string) $this->input->post('otp1')),
				trim((string) $this->input->post('otp2')),
				trim((string) $this->input->post('otp3')),
				trim((string) $this->input->post('otp4'))
			];
			$otpCode = implode('', $otpArray);
			$newPassword = (string) $this->input->post('newPassword');
			$verifyPassword = $this->input->post('verifyPassword');
			$requestedEmail = trim((string) ($this->session->userdata("requestedEmail") ?? ''));

			if ($newPassword !== '') {
				$rateBucket = 'fp_otp:' . strtolower($requestedEmail !== '' ? $requestedEmail : (string) $this->input->ip_address());

				if ($requestedEmail === '') {
					$error_message = 'Password reset session has expired. Please request a new OTP.';
				} elseif (!preg_match('/^\d{4,6}$/', $otpCode)) {
					$error_message = 'Please enter a valid OTP code.';
				} elseif (strlen($newPassword) < 8) {
					$error_message = 'New password must be at least 8 characters.';
				} elseif ($verifyPassword !== null && $verifyPassword !== '' && $verifyPassword !== $newPassword) {
					$error_message = 'Passwords do not match.';
				} elseif (!$this->is_within_rate_limit($rateBucket, 5, 600)) {
					$error_message = 'Too many failed OTP attempts. Please try again later.';
				} else {
					$result = $this->apiclient->put("users/forgot_password", [
						"otp"      => $otpCode,
						"request"  => $requestedEmail,
						"password" => $newPassword
					]);

					$isExplicitFailure = !is_object($result)
						|| (isset($result->status) && ($result->status === 0 || $result->status === '0' || $result->status === false))
						|| (isset($result->message) && (
							stripos((string) $result->message, 'invalid') !== false
							|| stripos((string) $result->message, 'not valid') !== false
							|| stripos((string) $result->message, 'error') !== false
							|| stripos((string) $result->message, 'expired') !== false
							|| stripos((string) $result->message, 'failed') !== false
						));

					if (!$isExplicitFailure && isset($result->message)) {
						$this->clear_rate_limit($rateBucket);
						$this->session->unset_userdata('requestedEmail');
						$success_message = 'Password successfully reset.';
					} else {
						$this->record_rate_limit_attempt($rateBucket, 600);
						$error_message = 'Request not success. OTP is not valid';
					}
				}
			}
		}

		$data['success_message'] = $success_message;
		$data['error_message'] = $error_message;
		$data['content'] = $this->load->view("otp", $data, TRUE);
		$this->load->view("withoutfoothead", $data);
	}
}
