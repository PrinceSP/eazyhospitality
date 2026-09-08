<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends MY_Controller
{

	public function index()
	{
		$tncValue = $this->input->post('tncVal');

		// Update TNC if provided
		if ($tncValue !== null) {
			$this->apiclient->put("users/edit", ["tnc" => $tncValue]);
			redirect(base_url());
			return;
		}

		// Refresh TNC in session if logged in
		if ($this->session->userdata('token') != "") {
			$this->session->unset_userdata("tnc");
			$profileData = $this->apiclient->get("users/profile");
			if (isset($profileData->data)) {
				$this->session->set_userdata(array("tnc" => $profileData->data->tnc));
			}
		}

		$projectResponse = $this->apiclient->get("booking/get_project", [], 300); // Cache for 5 minutes
		$data['project'] = $projectResponse->data ?? [];
		$data['content'] = $this->load->view("home", $data, TRUE);
		$this->load->view("template", $data);
	}
}
