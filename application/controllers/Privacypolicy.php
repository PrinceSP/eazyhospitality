<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Privacypolicy extends MY_Controller
{
  public function index()
  {
    $data['content'] = $this->load->view("privacy_policy", [], TRUE);
    $this->load->view("withoutfoothead", $data);
  }
}
