<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Article extends CI_Controller {
	public function index()
	{
		$response = $this->apiclient->get("booking/get_project", [], 300); // Cache for 5 minutes
		$data['project'] = $response->data ?? [];
		$data['content'] = $this->load->view("article", $data, TRUE);
		$this->load->view("template", $data);
	}
}
