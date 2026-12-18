<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends MY_Controller
{

	public function index()
	{
		$tncValue = $this->input->post('tncVal');

		// Update TNC if provided via authenticated POST with valid binary value
		if (
			strtoupper((string) $this->input->method(TRUE)) === 'POST'
			&& $this->get_auth_token()
			&& $tncValue !== null
			&& in_array((string) $tncValue, ['0', '1'], true)
		) {
			$this->apiclient->put("users/edit", ["tnc" => (string) $tncValue]);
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
		$allProjects = (is_object($projectResponse) && isset($projectResponse->data) && is_array($projectResponse->data))
			? $projectResponse->data
			: [];

		$hotelProjects = [];
		$villaProject = null;
		foreach ($allProjects as $proj) {
			if (!is_object($proj)) {
				continue;
			}
			$projId = (string) ($proj->id ?? '');
			$projName = (string) ($proj->name ?? '');
			if ($projId === '8' || stripos($projName, 'villa') !== false) {
				$villaProject = $proj;
				continue;
			}
			$hotelProjects[] = $proj;
		}

		$data['project'] = $hotelProjects;
		$data['villa_project'] = $villaProject;
		$data['content'] = $this->load->view("home", $data, TRUE);
		$this->load->view("template", $data);
	}
}
