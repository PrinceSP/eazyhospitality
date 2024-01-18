<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ForgotPassword extends CI_Controller {
  public function index() {
    $api_url = $this->config->item('api_url');
    $forgotPasswordemail = $this->input->post('forgotPasswordemail');
    $url = $api_url . "users/forgot_password/request";
    $data_string = array("username" => $forgotPasswordemail);

    $makeApiRequest = function ($url, $updateValue) {
      $ch = curl_init($url);
      curl_setopt_array($ch, [
        CURLOPT_SSL_VERIFYPEER => 0,
        CURLOPT_CUSTOMREQUEST => "PUT",
        CURLOPT_POST => 1,
        CURLOPT_POSTFIELDS => $updateValue,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
      ]);
      return json_decode(curl_exec($ch)) ?? [];
    };

    $result = $makeApiRequest($url, $data_string);
    $this->session->set_userdata("usernameForgot", $forgotPasswordemail);

    if (@$result->status == 1) {
      // Reset data after success
      $this->input->post('forgotPasswordemail', null); // or $this->input->post('forgotPasswordemail', '');
      // Set success message
      $this->session->set_flashdata('success_message', 'Password reset information has been sent successfully to associated email.');
    }

    // Check if there is a success message in the session
    $data['success_message'] = $this->session->flashdata('success_message');

    // Load the view
    $data['content'] = $this->load->view("view_forgot_password", $data, TRUE);
    $this->load->view("withoutfoothead", $data);
  }
}
?>
