<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Profile extends CI_Controller
{

	public function index()
	{
		$updateValue = $this->input->post();
		$api_url = $this->config->item('api_url');
		$profile_url = $api_url . "users/profile";
		$memberId_url = $api_url . "installment/detail";
		$updateProfile = $api_url . "users/edit";
		$updatePassword = "https://admin.eazyproperty.co.id/auth/change_password";

		$makeApiPP = function ($url, $token = '', $data = NULL) {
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

		$this->session->set_flashdata('success_message', '');
		$changePassword = function ($url, $data, $token = '') {
			$ch = curl_init($url);
			$curlOptions = [
				CURLOPT_SSL_VERIFYPEER => 0,
				CURLOPT_CUSTOMREQUEST => "POST",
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

		$result = $changePassword(
			$updatePassword,
			array("password" => $this->input->post("newChangePassword")),
			$this->session->userdata('token')
		);

		if (isset($result->message) && $result->message == "success") {
			$this->input->post('newChangePassword', null);
			$this->session->set_flashdata('success_message', 'Request not success.');
		} else {
			$this->session->set_flashdata('success_message', 'Password has been successfully reset');
		}

		$successUpdate = $makeApiPP($updateProfile, $this->session->userdata('token'), $updateValue);
		$data['profile'] = $makeApiRequest($profile_url, $this->session->userdata('token'));
		$data['member_id'] = $makeApiRequest($memberId_url, $this->session->userdata('token'));
		$data['content'] = $this->load->view("profile", $data, TRUE);
		$this->load->view("template", $data);
	}

	public function get_installment_history(){
		if ($this->session->userdata('token') == "") {
			$this->output->set_status_header(401);
			echo json_encode(['error' => 'Unauthorized']);
			return;
		}

		$bearerToken = $this->session->userdata('token');
		$api_url = "https://admin.eazyproperty.co.id/api/v1/installment/history";

		// Get the member_id from the client-side request
		$post_data = json_decode(file_get_contents('php://input'), true);
		$member_id = $post_data['id_member'] ?? null;

		if (empty($member_id)) {
			$this->output->set_status_header(400);
			echo json_encode(['error' => 'Member ID is required']);
			return;
		}

		$data_to_send = json_encode([
			'id_member' => $member_id,
			'all' => 1
		]);

		$ch = curl_init($api_url);
		curl_setopt_array($ch, [
			CURLOPT_SSL_VERIFYPEER => 0,
			CURLOPT_CUSTOMREQUEST => "POST",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTPHEADER => [
				'Authorization: Bearer ' . $bearerToken,
				'Content-Type: application/json',
				'Content-Length: ' . strlen($data_to_send) // Important for POST requests
			],
			CURLOPT_POSTFIELDS => $data_to_send,
		]);

		$response = curl_exec($ch);
		$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		$this->output
			->set_status_header($http_code)
			->set_content_type('application/json')
			->set_output($response);
	}

	public function installment_pay()
	{
		if ($this->session->userdata('token') == "") {
			$this->output->set_status_header(401);
			echo json_encode(['error' => 'Unauthorized']);
			return;
		}

		$bearerToken = $this->session->userdata('token');
		$api_url = "https://admin.eazyproperty.co.id/api/v1/installment/pay";
		$paymentData = $this->session->userdata('payment_data_installment');
		$member_id = $paymentData['id'] ?? null;
		$amount    = $paymentData['amount'] ?? null;
		$method = $this->input->get('method') ?? null;

		// Validate input
		if (empty($member_id)) {
			$this->output->set_status_header(400);
			echo json_encode(['error' => 'Id member is required!']);
			return;
		}

		if (empty($amount)) {
			$this->output->set_status_header(400);
			echo json_encode(['error' => 'Amount is required!']);
			return;
		}
		
		if (empty($method)) {
			$this->output->set_status_header(400);
			echo json_encode(['error' => 'Method is required!']);
			return;
		}

		// Prepare data to send to external API
		$data_to_send = json_encode([
			'id_member' => $member_id,
			'amount'    => $amount,
			'method'		=> $method
		]);

		// Set up cURL request
		$ch = curl_init($api_url);
		curl_setopt_array($ch, [
			CURLOPT_SSL_VERIFYPEER  => false,
			CURLOPT_RETURNTRANSFER  => true,
			CURLOPT_FOLLOWLOCATION  => true,
			CURLOPT_CUSTOMREQUEST   => "POST",
			CURLOPT_HTTPHEADER      => [
				'Authorization: Bearer ' . $bearerToken,
				'Content-Type: application/json',
				'Content-Length: ' . strlen($data_to_send)
			],
			CURLOPT_POSTFIELDS      => $data_to_send
		]);

		$response   = curl_exec($ch);
		$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		$curl_error = curl_error($ch);
		curl_close($ch);

		// If cURL error, return 500
		if ($curl_error) {
			return $this->output
				->set_status_header(500)
				->set_content_type('application/json')
				->set_output(json_encode(['error' => 'cURL error: ' . $curl_error]));
		}

		// Return API response directly
		return $this->output
			->set_status_header($http_code)
			->set_content_type('application/json')
			->set_output($response->payment_page_url);
	}

	public function set_payment_session()
	{
		
		if ($this->session->userdata('token') == "") {
			$this->session->set_flashdata('error', 'Session expired. Please log in.');
			redirect('login');
			return;
		}
		
		$id_member = $this->input->post('id_member');    
		$amount    = $this->input->post('amount');

		print_r($id_member, $amount);


		// 3. Validation
		if (empty($id_member) || empty($amount)) {
			$this->session->set_flashdata('error', 'Missing payment details.');
			redirect('profile'); 
			return;
		}

		// 4. Set the CodeIgniter Session Data
		$session_data = [
			'id'     => $id_member,
			'amount' => $amount,
		];

		$this->session->set_userdata("payment_data_installment",$session_data);

		// 5. Final Redirect to the payment_method view
		redirect(base_url('payment_methods_installment'));
	}
}
