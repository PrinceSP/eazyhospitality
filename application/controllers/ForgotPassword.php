<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ForgotPassword extends CI_Controller
{
  public function index()
  {
    $success_message = '';
    $error_message = '';

    // Check if the form was submitted
    if ($this->input->server('REQUEST_METHOD') === 'POST' && $this->input->post('forgotPasswordemail')) {
      $api_url = $this->config->item('api_url');
      $forgotPasswordemail = $this->input->post('forgotPasswordemail');
      $this->session->set_userdata(array("requestedEmail" => $forgotPasswordemail));
      $url = $api_url . "users/forgot_password/request";
      $data_string = array("request" => $forgotPasswordemail);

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

      if ($result->message === 'OTP sent, check your email') {
        $success_message = 'Password reset information has been sent successfully to the associated email.';
        $this->input->post('forgotPasswordemail', null);
      } else {
        $this->session->set_flashdata("error_message",$result->message);
      }
    }

    $data['success_message'] = $success_message;
    $data['content'] = $this->load->view("view_forgot_password", $data, TRUE);
    $this->load->view("withoutfoothead", $data);
  }

  public function otp()
  {
    $success_message = '';
    $error_message = '';

    $api_url = $this->config->item('api_url');
    $otp = array($this->input->post('otp1'), $this->input->post('otp2'), $this->input->post('otp3'), $this->input->post('otp4'));
    $newPassword = $this->input->post('newPassword');
    $url = $api_url . "users/forgot_password";
    $data_string = array("otp" => implode($otp), "request" => $this->session->userdata("requestedEmail"), "password" => $newPassword);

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

    if ($result->message == "Invalid OTP.") {
      $error_message = "Request not success. OTP is not valid";
      $this->input->post('otp', null);
      $this->input->post('newPassword', null);
    } elseif ($result->message == "OTP not valid") {
      NULL;
    } else {
      $success_message = 'Password successfully reset.';
      $this->input->post('otp', null);
      $this->input->post('newPassword', null);
    }

    $data['success_message'] = $success_message;
    $data['error_message'] = $error_message;
    $data['content'] = $this->load->view("view_otp", $data, TRUE);
    $this->load->view("withoutfoothead", $data);
  }
}
