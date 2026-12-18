<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Myproperty extends MY_Controller {

	public function index()
	{
		if (!$this->session->userdata('token')) {
			redirect(base_url('login'));
			return;
		}

		$inputPost = $this->input->post();

		// 1. Fetch Profile for Lot Data
		$profileResult = $this->apiclient->get("users/profile");

		$data['installmentResult5'] = [0, 0, 0, 0];
		$data['installmentResult7'] = [0, 0, 0, 0];
		$data['installmentResult4'] = [0, 0, 0, 0];

		if ($profileResult && isset($profileResult->lot) && is_array($profileResult->lot)) {
			if (isset($profileResult->lot[0][1])) {
				$data['installmentResult5'] = array($profileResult->lot[0][1] ?? 0, $profileResult->free_lot_used[0][1] ?? 0, $profileResult->lot_entrusted[0][1] ?? 0, $profileResult->free_lot_remaining[0][1] ?? 0);
			}
			if (isset($profileResult->lot[1][1])) {
				$data['installmentResult7'] = array($profileResult->lot[1][1] ?? 0, $profileResult->free_lot_used[1][1] ?? 0, $profileResult->lot_entrusted[1][1] ?? 0, $profileResult->free_lot_remaining[1][1] ?? 0);
			}
			if (isset($profileResult->lot[2][1])) {
				$data['installmentResult4'] = array($profileResult->lot[2][1] ?? 0, $profileResult->free_lot_used[2][1] ?? 0, $profileResult->lot_entrusted[2][1] ?? 0, $profileResult->free_lot_remaining[2][1] ?? 0);
			}
		}

		// 2. Handle Entrustment (POST only, allowlisted project IDs & bounded positive ticket count)
		if (strtoupper((string) $this->input->method(TRUE)) === 'POST') {
			$projectId = trim((string) ($inputPost["id_project5"] ?? $inputPost["id_project4"] ?? $inputPost["id_project7"] ?? ''));
			$rawInputValue = $inputPost["numberInput5"] ?? $inputPost["numberInput4"] ?? $inputPost["numberInput7"] ?? null;
			$inputValue = is_numeric($rawInputValue) ? (int) $rawInputValue : 0;

			$availableByProject = [
				'5' => (int) ($data['installmentResult5'][3] ?? 0),
				'4' => (int) ($data['installmentResult4'][3] ?? 0),
				'7' => (int) ($data['installmentResult7'][3] ?? 0),
			];

			if (
				isset($availableByProject[$projectId])
				&& $inputValue > 0
				&& $inputValue <= $availableByProject[$projectId]
			) {
				$entrustResult = $this->apiclient->put("lot/entrusted", ["id_project" => $projectId, "num" => $inputValue]);
				if (isset($entrustResult->message) && $entrustResult->message == "success") {
					redirect('myproperty?success_entrust');
					return;
				}
			}
		}

		// 3. Fetch Projects and Properties
		$projectResponse = $this->apiclient->get("booking/get_project", [], 300); // Cache for 5 minutes
		$data['projectResult'] = $projectResponse->data ?? [];

		$propertyResponse = $this->apiclient->get("customer/property");
		$data['customerResult'] = $propertyResponse->data ?? [];

		$data['content'] = $this->load->view("property", $data, TRUE);
		$this->load->view("template", $data);
	}
}
