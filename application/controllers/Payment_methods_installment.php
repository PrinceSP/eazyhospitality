<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Payment_methods_installment extends MY_Controller
{
  public function index()
  {
    if (!$this->get_auth_token()) {
      redirect(base_url('login'));
      return;
    }

    $paymentData = $this->session->userdata('payment_data_installment');

    if (!$paymentData) {
      redirect(base_url());
      return;
    }

    $data['payment_installment'] = $paymentData;

    $data['content'] = $this->load->view("payment_methods_installment", $data, TRUE);
    $this->load->view("withoutfoothead", $data);
  }
}
