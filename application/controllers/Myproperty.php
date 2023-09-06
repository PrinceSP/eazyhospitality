<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Myproperty extends CI_Controller {

	public function index()
	{
		$api_url = $this->config->item('api_url');

		/////////////// banner top ////////////////////////////////////////////////////////////////////////

		$url = $api_url."booking/get_project";

		$ch=curl_init($url);

		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
		curl_setopt($ch, CURLOPT_POST, 0);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

		$resultJson = curl_exec($ch);
		$httpCode = curl_getinfo($ch);
		curl_close($ch);

		$resultArray = json_decode($resultJson);
		$datares = $resultArray->data;
		$data['project'] = $datares;
		
//		print "<pre>";	print_r($datares);	print "</pre>";
		/////////////// end banner top /////////////////////////////////////////////////////////////////

		$url = $api_url."customer/property";
		$ch=curl_init($url);

		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
		curl_setopt($ch, CURLOPT_POST, 0);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		if($this->session->userdata('token') != "")
		{
			curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.$this->session->userdata('token')));
		}

		$resultJson = curl_exec($ch);
		$httpCode = curl_getinfo($ch);
		curl_close($ch);

		$resultArray = json_decode($resultJson);
		$datares = $resultArray->data;

		$data['property'] = $datares;
//		print "<pre>";	print_r($datares);	print "</pre>";

		$url = $api_url."installment/7?id_member=".$this->session->userdata('username');
		$ch=curl_init($url);

		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
		curl_setopt($ch, CURLOPT_POST, 0);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		if($this->session->userdata('token') != "")
		{
			curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.$this->session->userdata('token')));
		}

		$resultJson = curl_exec($ch);
		$httpCode = curl_getinfo($ch);
		curl_close($ch);

		$resultArray = json_decode($resultJson);
//		$datares = $resultArray->data;

//		print "========================================== <pre>";	print_r($resultJson);	print "</pre>"; die();
		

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
			$("input.date-pick").datepicker({ 
			    startDate: "now()" 
			});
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
		$data['content'] = $this->load->view("view_myproperty", $data, TRUE);
		$this->load->view("template", $data);


	}
	public function installmentdetail()
	{
		$datapost = $this->input->post();
		$this->session->set_userdata(array("datapost" => $datapost));
		
		//print "<pre>";	print_r($this->session->userdata());	print "</pre>";
		
		$api_url = $this->config->item('api_url');
		$url = $api_url."installment/detail";
		$ch=curl_init($url);

		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
		curl_setopt($ch, CURLOPT_POST, 0);
//		curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		if($this->session->userdata('token') != "")
		{
			curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.$this->session->userdata('token')));
		}

		$resultJson = curl_exec($ch);
		$httpCode = curl_getinfo($ch);
		curl_close($ch);

		$resultArray = json_decode($resultJson);
		
//		print "<pre>";	print_r($httpCode);	print "</pre>";
		print "<pre>";	print_r($resultArray);	print "</pre>"; die();

		$data['js'] = '
		<script src="'.base_url().'js/infobox.js"></script>

		<!-- Check box and radio style iCheck -->
		<script>
		$("input").iCheck({
			checkboxClass: "icheckbox_square-grey",
			radioClass: "iradio_square-grey"
		});
		</script>
		';
		$data['datapost'] = $datapost;
		$data['room'] = $resultArray->data;
		$data['content'] = $this->load->view("view_room", $data, TRUE);
		$this->load->view("template", $data);


	}
}
