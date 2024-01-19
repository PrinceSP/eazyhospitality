<?php
  defined('BASEPATH') OR exit('No direct script access allowed');

  class ForgotPassword extends CI_Controller {
    public function index() {
      $api_url = $this->config->item('api_url');
      $forgotPasswordemail = $this->input->post('forgotPasswordemail');
      $url = $api_url . "users/forgot_password/request";
      $data_string = array("request" => $forgotPasswordemail);

      // Clear session data before API request
      // $this->session->unset_userdata('usernameForgot');
      $this->session->set_flashdata('success_message', ''); // Clear existing flashdata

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
      // Set the email in session data
      $this->session->set_userdata("usernameForgot", $forgotPasswordemail);

      // Check for success message in the API response
      if (isset($result->message) && $result->message == 'OTP sent, check your email') {
        // Reset data after success
        $this->input->post('forgotPasswordemail', null);
        // Set success message
        $this->session->set_flashdata('success_message', 'Password reset information has been sent successfully to the associated email.');
      }

      // Load the view
      $data['content'] = $this->load->view("view_forgot_password", [], TRUE);
      $this->load->view("withoutfoothead", $data);
    }
    public function otp() {
      $api_url = $this->config->item('api_url');
      $otp = array($this->input->post('otp1'),$this->input->post('otp2'),$this->input->post('otp3'),$this->input->post('otp4'));
      $newPassword = $this->input->post('newPassword');
      $url = $api_url."users/forgot_password";
      $data_string = array("otp" => implode($otp),"request"=>$this->session->userdata("usernameForgot"),"password"=>$newPassword);
      print_r($data_string);
      // die(0);
      // $this->session->unset_userdata('usernameForgot');
      // $this->session->set_flashdata('success_message', ''); // Clear existing flashdata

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
      print_r($result);

      // Check for success message in the API response
      if (isset($result->message) && $result->message == "OTP not valid") {
        $this->input->post('otp', null);
        $this->input->post('newPassword', null);
        $this->session->set_flashdata('success_message', 'Request not success.');
      }
      $this->session->set_flashdata('success_message', 'Password successfully reset');

      // Load the view
      $data['content'] = $this->load->view("view_otp", [], TRUE);
      $this->load->view("withoutfoothead", $data);
    }
  }
?>
