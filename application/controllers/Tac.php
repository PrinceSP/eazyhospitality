<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tac extends CI_Controller
{
	public function index()
	{
		$data['content'] = $this->load->view("terms_condition", [], TRUE);
		$this->load->view("withoutfoothead", $data);
	}
}
