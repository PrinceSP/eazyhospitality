<?php
defined('BASEPATH') or exit('No direct script access allowed');

class PrivacyPolicy extends CI_Controller
{
  public function index()
  {
    $data['content'] = $this->load->view("view_privacy_policy", [], TRUE);
    $this->load->view("withoutfoothead", $data);
  }
}
