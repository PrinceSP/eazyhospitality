<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Profile extends CI_Controller
{

	public function index()
	{
		if (!$this->session->userdata('token')) {
			redirect(base_url('login'));
			return;
		}

		$updateValue = $this->input->post();
		
		// 1. Password Change Logic
		$newPassword = $this->input->post("newChangePassword");
		if ($newPassword) {
			$result = $this->apiclient->post("../auth/change_password", ["password" => $newPassword]);
			if (isset($result->message) && $result->message == "success") {
				$this->session->set_flashdata('success_message', 'Password has been successfully reset');
			} else {
				$this->session->set_flashdata('success_message', 'Request not success.');
			}
		}

		// 2. Profile Update Logic
		if ($updateValue) {
			$this->apiclient->put("users/edit", $updateValue);
		}

		// 3. Fetch Profile and Member Info
		$profileResponse = $this->apiclient->get("users/profile");
		$data['profile'] = $profileResponse->data ?? [];

		$memberResponse = $this->apiclient->get("installment/detail");
		$data['member_id'] = $memberResponse->data ?? [];

		$data['content'] = $this->load->view("profile", $data, TRUE);
		$this->load->view("template", $data);
	}

	public function get_installment_history()
	{
		if ($this->session->userdata('token') == "") {
			$this->output->set_status_header(401);
			echo json_encode(['error' => 'Unauthorized']);
			return;
		}

		$post_data = json_decode(file_get_contents('php://input'), true);
		$member_id = $post_data['id_member'] ?? null;

		if (empty($member_id)) {
			$this->output->set_status_header(400);
			echo json_encode(['error' => 'Member ID is required']);
			return;
		}

		$response = $this->apiclient->post("installment/history", [
			'id_member' => $member_id,
			'all' => 1
		]);

		$this->output
			->set_status_header(200)
			->set_content_type('application/json')
			->set_output(json_encode($response));
	}

	public function installment_pay()
	{
		if ($this->session->userdata('token') == "") {
			$this->output->set_status_header(401);
			echo json_encode(['error' => 'Unauthorized']);
			return;
		}

		$paymentData = $this->session->userdata('payment_data_installment');
		$member_id = $paymentData['id'] ?? null;
		$amount    = $paymentData['amount'] ?? null;
		$method = $this->input->get('method') ?? null;

		if (empty($member_id) || empty($amount) || empty($method)) {
			$this->output->set_status_header(400);
			echo json_encode(['error' => 'Missing required payment data!']);
			return;
		}

		$response = $this->apiclient->post("installment/pay", [
			'id_member' => $member_id,
			'amount'    => $amount,
			'method'		=> $method
		]);

		if (isset($response->payment_page_url)) {
			return redirect($response->payment_page_url);
		}

		$this->output->set_status_header(500);
		echo json_encode(['error' => 'Failed to generate payment URL']);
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

		if (empty($id_member) || empty($amount)) {
			$this->session->set_flashdata('error', 'Missing payment details.');
			redirect('profile'); 
			return;
		}

		$this->session->set_userdata("payment_data_installment", [
			'id'     => $id_member,
			'amount' => $amount,
		]);

		redirect(base_url('payment_methods_installment'));
	}
}
