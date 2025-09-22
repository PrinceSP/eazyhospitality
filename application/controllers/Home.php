<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
	
	public function index(){
		$api_url = $this->config->item('api_url');
		$tncValue = $this->input->post('tncVal');
		$url = $api_url."booking/get_project";
		$updateTnc = $api_url."users/edit";
		$profileURL = $api_url."users/profile";

		$makeApiRequest = function ($url, $token = '') {
      $ch = curl_init($url);
      curl_setopt_array($ch, [
        CURLOPT_SSL_VERIFYPEER => 0,
        CURLOPT_CUSTOMREQUEST => "GET",
        CURLOPT_POST => 0,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTPHEADER => ($token !== "") ? ['Authorization: Bearer ' . $token] : [],
      ]);
      return json_decode(curl_exec($ch))->data ?? [];
    };

		$changeTNC = function ($url, $token = '',$data=NULL) {
			$ch = curl_init($url);
			$curlOptions = [
				CURLOPT_SSL_VERIFYPEER => 0,
				CURLOPT_CUSTOMREQUEST => "PUT",
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_FOLLOWLOCATION => true,
			];
			if ($token !== '') {
				$curlOptions[CURLOPT_HTTPHEADER] = ['Authorization: Bearer ' . $token];
			}

			$curlOptions[CURLOPT_POST] = 1;
			$curlOptions[CURLOPT_POSTFIELDS] = $data;
			curl_setopt_array($ch, $curlOptions);
			return json_decode(curl_exec($ch)) ?? [];
		};
		$changeTNC($updateTnc,$this->session->userdata('token'),array("tnc" => $tncValue));
		if (isset($_POST["tncVal"])) {
			header("Refresh:0");
		}

		if ($this->session->userdata('token')!="") {
			$this->session->unset_userdata("tnc");
			$tncData = $makeApiRequest($profileURL,$this->session->userdata('token'));
			$this->session->set_userdata(array("tnc" => $tncData->tnc));
		}

		// $ip_address  = $this->input->ip_address();
		// $user_agent  = $this->input->user_agent();
		// $headers     = $this->input->request_headers();

		// echo "IP Address: " . $ip_address . "<br>";
		// echo "User Agent: " . $user_agent . "<br>";
		// print_r($headers);

		$data['project'] = $makeApiRequest($url,$this->session->userdata('token'));
		$data['content'] = $this->load->view("home", $data, TRUE);
		$this->load->view("template", $data);
	}
}
