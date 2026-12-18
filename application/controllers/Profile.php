<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Profile extends MY_Controller
{
	/** Allowed installment payment gateway channels */
	private const ALLOWED_INSTALLMENT_METHODS = [
		'bca', 'bri', 'bni', 'mandiri', 'permata', 'bsi', 'cimb', 'bjb', 'sampoerna', 'bnc',
		'qris', 'cc', 'indomaret',
	];

	public function index()
	{
		if (!$this->get_auth_token()) {
			redirect(base_url('login'));
			return;
		}

		if (strtoupper((string) $this->input->method(TRUE)) === 'POST') {
			// 1. Password Change Logic (isolated from profile edit)
			$newPassword = (string) ($this->input->post("newChangePassword") ?? '');
			if ($newPassword !== '') {
				$verifyPassword = $this->input->post("verifyNewChangePassword");
				if (strlen($newPassword) < 8) {
					$this->session->set_flashdata('success_message', 'Password must be at least 8 characters.');
				} elseif ($verifyPassword !== null && $verifyPassword !== '' && (string) $verifyPassword !== $newPassword) {
					$this->session->set_flashdata('success_message', 'Passwords do not match.');
				} else {
					$result = $this->apiclient->post("../auth/change_password", ["password" => $newPassword]);
					if (isset($result->message) && $result->message == "success") {
						$this->session->set_flashdata('success_message', 'Password has been successfully reset');
					} else {
						$this->session->set_flashdata('success_message', 'Request not success.');
					}
				}
			} else {
				// 2. Profile Update Logic — strict field allowlist prevents Mass Assignment
				$allowedFields = [
					'sex',
					'bank_name',
					'bank_account_number',
					'bank_account_owner_name',
					'bank_account_swift_code',
					'bank_account_branch_name',
				];
				$sanitizedUpdate = [];
				foreach ($allowedFields as $field) {
					$val = $this->input->post($field);
					if ($val !== null) {
						$trimmed = trim((string) $val);
						if ($field === 'sex') {
							if (in_array($trimmed, ['Male', 'Female'], true)) {
								$sanitizedUpdate[$field] = $trimmed;
							}
						} else {
							$sanitizedUpdate[$field] = mb_substr($trimmed, 0, 150);
						}
					}
				}

				if (!empty($sanitizedUpdate)) {
					$this->apiclient->put("users/edit", $sanitizedUpdate);
				}
			}
		}

		// 3. Fetch Profile and Member Info
		$profileResponse = $this->apiclient->get("users/profile");
		$data['profile'] = $profileResponse->data ?? (object) [];

		$memberResponse = $this->apiclient->get("installment/detail");
		$data['member_id'] = (isset($memberResponse->data) && is_array($memberResponse->data))
			? $memberResponse->data
			: [];

		$data['content'] = $this->load->view("profile", $data, TRUE);
		$this->load->view("template", $data);
	}

	public function get_installment_history()
	{
		if (!$this->get_auth_token()) {
			$this->json_response(['error' => 'Unauthorized'], 401);
			return;
		}

		if (strtoupper((string) $this->input->method(TRUE)) !== 'POST') {
			$this->json_response(['error' => 'Method not allowed'], 405);
			return;
		}

		$post_data = json_decode((string) file_get_contents('php://input'), true);
		$member_id = is_array($post_data) ? ($post_data['id_member'] ?? null) : null;
		if ($member_id === null) {
			$member_id = $this->input->post('id_member');
		}
		$member_id = trim((string) ($member_id ?? ''));

		if ($member_id === '') {
			$this->json_response(['error' => 'Member ID is required'], 400);
			return;
		}

		// Verify ownership against the authenticated user's installment memberships (prevents IDOR)
		$ownedMemberIds = $this->get_owned_member_ids();
		if (!in_array($member_id, $ownedMemberIds, true)) {
			$this->json_response(['error' => 'Forbidden'], 403);
			return;
		}

		$response = $this->apiclient->post("installment/history", [
			'id_member' => $member_id,
			'all'       => 1
		]);

		$this->json_response($response, 200);
	}

	public function installment_pay()
	{
		if (!$this->get_auth_token()) {
			redirect(base_url('login'));
			return;
		}

		if (strtoupper((string) $this->input->method(TRUE)) !== 'POST') {
			redirect(base_url('payment_methods_installment'));
			return;
		}

		$paymentData = $this->session->userdata('payment_data_installment');
		$member_id = trim((string) ($paymentData['id'] ?? ''));
		$amount = (int) ($paymentData['amount'] ?? 0);
		$method = strtolower(trim((string) ($this->input->post('method') ?? '')));

		if ($member_id === '' || $amount <= 0 || !in_array($method, self::ALLOWED_INSTALLMENT_METHODS, true)) {
			$this->session->set_flashdata('error', 'Invalid or missing payment data.');
			redirect(base_url('payment_methods_installment'));
			return;
		}

		$response = $this->apiclient->post("installment/pay", [
			'id_member' => $member_id,
			'amount'    => $amount,
			'method'    => $method
		]);

		$paymentUrl = $this->extract_payment_url($response);
		if ($paymentUrl !== null) {
			$this->session->unset_userdata('payment_data_installment');
			redirect($paymentUrl);
			return;
		}

		log_message('error', 'Installment pay failed: ' . json_encode($response));
		show_error('Failed to generate payment URL: ' . $this->extract_api_error($response), 500, 'Payment Error');
	}

	public function set_payment_session()
	{
		if (!$this->get_auth_token()) {
			$this->session->set_flashdata('error', 'Session expired. Please log in.');
			redirect('login');
			return;
		}

		if (strtoupper((string) $this->input->method(TRUE)) !== 'POST') {
			redirect('profile');
			return;
		}

		$id_member = trim((string) ($this->input->post('id_member') ?? ''));
		$amountRaw = $this->input->post('amount');
		$amount = is_numeric($amountRaw) ? (int) round((float) $amountRaw) : 0;

		if ($id_member === '' || $amount <= 0) {
			$this->session->set_flashdata('error', 'Missing payment details.');
			redirect('profile');
			return;
		}

		// Verify ownership of the member ID
		$ownedMemberIds = $this->get_owned_member_ids();
		if (!in_array($id_member, $ownedMemberIds, true)) {
			log_message('error', 'Unauthorized installment payment attempt for non-owned member ID.');
			$this->session->set_flashdata('error', 'Invalid membership account.');
			redirect('profile');
			return;
		}

		// Verify submitted amount matches an actual unpaid installment from backend history
		if (!$this->is_valid_unpaid_installment_amount($id_member, $amount)) {
			log_message('error', 'Installment payment amount mismatch for member ' . $id_member . ': ' . $amount);
			$this->session->set_flashdata('error', 'Invalid installment payment amount.');
			redirect('profile');
			return;
		}

		$this->session->set_userdata("payment_data_installment", [
			'id'     => $id_member,
			'amount' => $amount,
		]);

		redirect(base_url('payment_methods_installment'));
	}

	/**
	 * Fetch all membership IDs owned by the currently authenticated user.
	 *
	 * @return array<int, string>
	 */
	private function get_owned_member_ids(): array
	{
		$memberResponse = $this->apiclient->get("installment/detail");
		$items = (is_object($memberResponse) && isset($memberResponse->data) && is_array($memberResponse->data))
			? $memberResponse->data
			: [];

		$owned = [];
		foreach ($items as $item) {
			if (!is_object($item)) {
				continue;
			}
			foreach (['nomor_anggota', 'nomor_anggota_elite', 'nomor_anggota_elite_plus'] as $key) {
				$code = trim((string) ($item->{$key} ?? ''));
				if ($code !== '' && $code !== '-') {
					$owned[$code] = true;
				}
			}
		}

		return array_keys($owned);
	}

	/**
	 * Verify that the requested payment amount matches an unpaid installment row
	 * returned by the backend for the user's owned member ID.
	 *
	 * @param string $memberId
	 * @param int    $requestedAmount
	 * @return bool
	 */
	private function is_valid_unpaid_installment_amount(string $memberId, int $requestedAmount): bool
	{
		$historyResponse = $this->apiclient->post("installment/history", [
			'id_member' => $memberId,
			'all'       => 1
		]);
		$rows = (is_object($historyResponse) && isset($historyResponse->data) && is_array($historyResponse->data))
			? $historyResponse->data
			: [];

		if (empty($rows)) {
			return false;
		}

		$lot = $this->session->userdata('lot');
		$totalLot = (int) ($lot[0][1] ?? 0) + (int) ($lot[1][1] ?? 0) + (int) ($lot[2][1] ?? 0);
		$multiplier = $totalLot >= 30 ? 30 : ($totalLot >= 10 ? 10 : 1);

		foreach ($rows as $row) {
			if (!is_object($row)) {
				continue;
			}
			if (trim((string) ($row->tanggal_pembayaran ?? '')) !== '-') {
				continue;
			}
			$baseAmount = parseRupiahToNumber((string) ($row->jumlah_pembayaran ?? ''));
			if ($baseAmount <= 0) {
				continue;
			}
			if ($requestedAmount === ($baseAmount * $multiplier) || $requestedAmount === $baseAmount) {
				return true;
			}
		}

		return false;
	}
}
