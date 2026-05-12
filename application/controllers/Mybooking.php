<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mybooking extends CI_Controller {

	public function index()
	{
		$response = $this->apiclient->get("booking/list");
		$data['room'] = $response->data ?? [];
		$data['content'] = $this->load->view("history", $data, TRUE);
		$this->load->view("template", $data);
	}

	public function booking_details()
	{
		$id = $this->uri->segment(3);
		$data["status"] = $this->uri->segment(4);
		
		$response = $this->apiclient->get("booking/" . $id . "/detail");
		$data['room'] = $response->data ?? [];
		$data['content'] = $this->load->view("booking_details", $data, TRUE);
		$this->load->view("template", $data);
	}
}
