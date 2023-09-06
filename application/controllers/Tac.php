<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tac extends CI_Controller {

	public function index()
	{
		$data = array();
		$data['content'] = $this->load->view("view_tac", $data, TRUE);
		$this->load->view("template", $data);

	}
}
