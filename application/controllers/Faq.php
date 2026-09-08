<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Faq extends MY_Controller {

	public function index()
	{
		$data = array();
		$data['content'] = $this->load->view("faq", $data, TRUE);
		$this->load->view("template", $data);
	}
}
