<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tac extends CI_Controller
{
	public function index()
	{
		$data['content'] = $this->load->view("view_tac", [], TRUE);
		$this->load->view("template", $data);
	}
}
