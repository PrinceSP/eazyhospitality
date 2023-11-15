<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Register extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('loginen');
        $this->load->library('form_validation');
        $this->load->helper('security');
    }
	public function index()
	{
		$data = NULL;
		$datapost = $this->input->post();
		if(count($datapost) > 0)
		{
			$this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[8]|xss_clean');
			$this->form_validation->set_rules('repassword', 'Confirm Password', 'trim|required|matches[password]|xss_clean');

			if ($this->form_validation->run() == FALSE)
			{
				$this->form_validation->set_error_delimiters('<div class="error">', '</div>');
			}
			else
			{
				$pass = new Loginen();
				$password = $pass->endect('encrypt', $datapost['password']);

				$api_url = $this->config->item('api_url');

				$url = $api_url."users/register";
				$data_string = array("mail_address" => "-", "date_of_birth" => "-", "place_of_birth" => "-", "ktp_address" => "-", "id_ktp" => $datapost['id_ktp'], "customer_name" => $datapost['customer_name'], "email" => $datapost['email'], "phone_number_1" => $datapost['phone_number_1'], "password" => $datapost['password']);
				$ch=curl_init($url);

				curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
				curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
				curl_setopt($ch, CURLOPT_POST, 1);
				curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

				$resultJson = curl_exec($ch);
				$httpCode = curl_getinfo($ch);
				$result = json_decode($resultJson);

				curl_close($ch);

				$status = $result->status;
        // echo $status;
				if($status == "1" || $status == "true")
				{
					$this->session->set_userdata(array("request" => $datapost['id_ktp']));
					$data['content'] = $this->load->view("view_register_success", $data, TRUE);
				}
				else
				{
					$this->session->set_flashdata('regpros', 1);
					$data['alert'] =$result->message;
					$data['content'] = $this->load->view("view_register", $data, TRUE);
				}
			}
		}
		else
		{
			$data['content'] = $this->load->view("view_register", $data, TRUE);
		}
		$this->load->view("template", $data);
	}
	function aktifasi()
	{
		$data = NULL;
		$api_url = $this->config->item('api_url');

		$datapost = $this->input->post();
		if(count($datapost) > 0)
		{
			$url = $api_url."users/register";
			$data_string = array("otp" => $datapost['otp'], "request" => $this->session->userdata('request'));
			$ch=curl_init($url);

			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
			curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
			curl_setopt($ch, CURLOPT_POST, 1);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

			$resultJson = curl_exec($ch);
			$httpCode = curl_getinfo($ch);
			$result = json_decode($resultJson);

			curl_close($ch);

			$status = $result->status;
			if($status == "1" || $status == "true")
			{
				$data['content'] = $this->load->view("view_register_aktifasi", $data, TRUE);
			}
			else
			{
				$this->session->set_flashdata('regpros', 1);
				$data['alert'] =$result->message;
				$data['content'] = $this->load->view("view_register_success", $data, TRUE);
			}
		}
		else
		{
			$data['content'] = $this->load->view("view_register_success", $data, TRUE);
		}
		$this->load->view("template", $data);
	}
}
