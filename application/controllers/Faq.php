<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Faq extends CI_Controller {

	public function index()
	{
		$data = array();
		$this->session->set_userdata('previous_page', $_SERVER['HTTP_REFERER']);
		$data['content'] = $this->load->view("view_faq", $data, TRUE);
		$this->load->view("template", $data);
	}
}
