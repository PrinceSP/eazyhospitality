<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Payment_methods extends CI_Controller
{
  public function index()
  {
    $paymentData = $this->session->userdata('payment_data');

    if (!$paymentData) {
      // fallback if accessed directly without checkout
      redirect('cek');
    }

    $data['payment'] = $paymentData; // pass to view
    $data['content'] = $this->load->view("payment_methods", $data, TRUE);
    $this->load->view("withoutfoothead", $data);
  }
}
