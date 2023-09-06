<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

	public function index()
	{
		$api_url = $this->config->item('api_url');

		$url = $api_url."booking/get_project";
//		$data_string = array("email" => '3578225603640001', "password" => 'password');

		$ch=curl_init($url);

		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
		curl_setopt($ch, CURLOPT_POST, 0);
//		curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

		$resultJson = curl_exec($ch);
		$httpCode = curl_getinfo($ch);
		curl_close($ch);

		$resultArray = json_decode($resultJson);
		$datares = $resultArray->data;
		$projectid = $this->uri->segment('3');

		$project_data = "";
		for ($i=0; $i < count($datares); $i++)
		{
			if($datares[$i]->id == $projectid)
			{
				$project_data = $datares[$i];
			}
		}
		$data['project'] = $project_data;
		
/*		print "<pre>";	print_r($project_data);	print "</pre>";
		print "<pre>";	print_r($resultArray);	print "</pre>"; die();*/

		$data["js"] = '
		<script src="'.base_url().'/asset/js/jquery.sliderPro.min.js"> </script>
		<script type="text/javascript">
		$(document).ready(function ($) {
			$("#Img_carousel").sliderPro({
				width: 960,
				height: 500,
				fade: true,
				arrows: true,
				buttons: false,
				fullScreen: false,
				smallSize: 500,
				startSlide: 0,
				mediumSize: 1000,
				largeSize: 3000,
				thumbnailArrows: true,
				autoplay: false
			});
		});
		</script>

		<!-- Date and time pickers -->
		<script>
		$("input.date-pick").datepicker("setDate", "today");
		</script>

		<!-- Map -->
		<script src="http://maps.googleapis.com/maps/api/js"> </script>
		<script src="'.base_url().'/asset/js/map.js"> </script>
		<script src="'.base_url().'/asset/js/infobox.js"> </script>

		<!-- Carousel -->
		<script>
		$(".carousel-thumbs-2").owlCarousel({
			loop:false,
			margin:5,
			responsiveClass:true,
			nav:false,
			responsive:{
				0:{
					items:1
				},
				600:{
					items:3
				},
				1000:{
					items:4,
					nav:false
				}
			}
		});
		</script>

		<!--Review modal validation -->
		<script src="'.base_url().'/asset/assets/validate.js"> </script>
		';
		$data['content'] = $this->load->view("view_login", $data, TRUE);
		$this->load->view("template", $data);


	}
	function logpros()
	{
		$datapost = $this->input->post();
		
		$api_url = $this->config->item('api_url');

		$url = $api_url."users/login";
		$data_string = array("email" => $datapost['email'], "password" => $datapost['password']);
		$ch=curl_init($url);

		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PATCH");
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

		$resultJson = curl_exec($ch);
		$httpCode = curl_getinfo($ch);
		$result = json_decode($resultJson);

		curl_close($ch);
		
		$status = $result->status;
		if($status == "1")
		{
			$url = $api_url."users/profile";

			$ch=curl_init($url);

			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
			curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
			curl_setopt($ch, CURLOPT_POST, 0);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.$result->token));

			$resultJson = curl_exec($ch);
			$httpCode = curl_getinfo($ch);
			curl_close($ch);

			$resultArray = json_decode($resultJson);
			$datares = $resultArray->data;

			$this->session->set_userdata(array("username" => $datares->username));
			$this->session->set_userdata(array("customer_name" => $datares->customer_name));
			$this->session->set_userdata(array("ktp" => $datares->id_ktp));
			$this->session->set_userdata(array("email" => $datares->email));
			$this->session->set_userdata(array("token" => $result->token));
			$this->session->set_userdata(array("lot" => $resultArray->lot));
/*		print "<pre>"; print_r($resultArray); print "</pre>"; print "<hr>";
		print "<pre>";	print_r($this->session->userdata());	print "</pre>";
		die();
*/
			redirect(base_url());
		}
		else
		{
			$this->session->set_flashdata('logpros', 1);
			redirect($this->agent->referrer());
		}
/*		print "<pre>"; print_r($result); print "</pre>"; print "<hr>";
		print "Status = ".$result->status;
		print "<hr>Token = ".@$result->token;*/
	}
	function logout()
	{
		$this->session->sess_destroy();
		redirect(site_url());
	}
}
