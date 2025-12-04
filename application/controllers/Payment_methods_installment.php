<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Payment_methods_installment extends CI_Controller
{
  public function index()
  {
    $paymentData = $this->session->userdata('payment_data_installment');

    if (!$paymentData) {
      redirect(base_url());
    }

    $data['payment_installment'] = $paymentData;

    $data['content'] = $this->load->view("payment_methods_installment", $data, TRUE);
    $this->load->view("withoutfoothead", $data);
  }
}
