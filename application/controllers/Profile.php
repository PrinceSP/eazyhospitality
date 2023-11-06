<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {

	public function index()
	{
		$gender = $this->input->post("sex");
		$api_url = $this->config->item('api_url');
		$profile_url = $api_url."users/profile";
		$memberId_url = $api_url."installment/detail";
		$updateGender = $api_url."users/edit";
		// print_r($gender);

		$data['js'] = '
			<script>
	    $("#tekan").click(function(){
	      $("#gender").submit();
	    });
			</script>
		';

		$makeApiPP = function ($url, $token = '', $method = "POST",$data=NULL) {
	    $ch = curl_init($url);
	    $curlOptions = [
        CURLOPT_SSL_VERIFYPEER => 0,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
	    ];
	    if ($token !== '') {
        $curlOptions[CURLOPT_HTTPHEADER] = ['Authorization: Bearer ' . $token];
	    }

	    if ($method === "POST" || $method === "PUT") {
        $curlOptions[CURLOPT_POST] = 1;
        $curlOptions[CURLOPT_POSTFIELDS] = $data;
	    }
	    curl_setopt_array($ch, $curlOptions);
	    return json_decode(curl_exec($ch)) ?? [];
		};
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
		$data['profile'] = $makeApiRequest($profile_url,$this->session->userdata('token'));
		$data['success'] = $makeApiPP($updateGender,$this->session->userdata('token'),"PUT",array("sex" => $gender));
		$data['member_id'] = $makeApiRequest($memberId_url,$this->session->userdata('token'));
		$data['content'] = $this->load->view("view_profile", $data, TRUE);
		$this->load->view("template", $data);
	}
}
