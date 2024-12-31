<?php
  defined('BASEPATH') OR exit('No direct script access allowed');

  class ForgotPassword extends CI_Controller {
    public function index() {
      $api_url = $this->config->item('api_url');
      $forgotPasswordemail = $this->input->post('forgotPasswordemail');
      $url = $api_url . "users/forgot_password/request";
      $data_string = array("request" => $forgotPasswordemail);

      $this->session->set_flashdata('success_message', '');
      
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

      if (isset($result->message) && $result->message == 'OTP sent, check your email') {
        $this->input->post('forgotPasswordemail', null);
        $this->session->set_flashdata('success_message', 'Password reset information has been sent successfully to the associated email.');
      }

      $data['content'] = $this->load->view("view_forgot_password", [], TRUE);
      $this->load->view("withoutfoothead", $data);
    }
    public function otp() {
      $api_url = $this->config->item('api_url');
      $otp = array($this->input->post('otp1'),$this->input->post('otp2'),$this->input->post('otp3'),$this->input->post('otp4'));
      $newPassword = $this->input->post('newPassword');
      $url = $api_url."users/forgot_password";
      $data_string = array("otp" => implode($otp),"request"=>$this->session->userdata("usernameForgot"),"password"=>$newPassword);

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

      if (isset($result->message) && $result->message == "OTP not valid") {
        $this->input->post('otp', null);
        $this->input->post('newPassword', null);
        $this->session->set_flashdata('success_message', 'Request not success.');
      }else{
        $this->session->set_flashdata('success_message', 'Password successfully reset');
        $this->session->unset_userdata('usernameForgot');
      }

      $data['content'] = $this->load->view("view_otp", [], TRUE);
      $this->load->view("withoutfoothead", $data);
    }
  }
?>
