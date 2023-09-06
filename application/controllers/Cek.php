<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cek extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
		$this->load->library('loginen');
    }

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


			$("#tekan").click(function(){
				if($("#checkout").val() != $("#checkin").val())
				{
		       		$("#myform").submit();
				}
			});

		</script>

		<!--Review modal validation -->
		<script src="'.base_url().'/asset/assets/validate.js"> </script>
		';
		$data['content'] = $this->load->view("view_cektanggal", $data, TRUE);
		$this->load->view("template", $data);


	}
	public function room()
	{
		$datapost = $this->input->post();
		$this->session->set_userdata(array("datapost" => $datapost));
		
		//print "<pre>";	print_r($this->session->userdata());	print "</pre>";
		
		$api_url = $this->config->item('api_url');
		$url = $api_url."booking/get_room/".$datapost['prdproj']."?start_date=".$datapost['start_date']."&end_date=".$datapost['end_date']."&guest=".$datapost['guest']."&room_count=".$datapost['room_count'];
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
		
//		print "<pre>";	print_r($resultJson);	print "</pre>";
//		print "<pre>";	print_r($resultArray);	print "</pre>"; die();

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
	public function room_detail()
	{

		$roomid = $this->uri->segment('3');
		$api_url = $this->config->item('api_url');

		$this->session->set_userdata(array("roomid" => $roomid));
		
		$datapost_sess = $this->session->userdata();
		$datapost = $datapost_sess['datapost'];
//		print "<pre>";	print_r($datapost);	print "</pre>";
		//$url = $api_url."booking/get_project";
//		$url = $api_url."booking/get_room/".$datapost['prdproj']."?start_date=".$datapost['start_date']."&end_date=".$datapost['end_date']."&room_count=".$datapost['room_count'];
		$url = $api_url."booking/get_room/".$datapost['prdproj']."?start_date=".$datapost['start_date']."&end_date=".$datapost['end_date']."&guest=".$datapost['guest']."&room_count=".$datapost['room_count'];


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

		$datares = $resultArray->data;

		$room_data = "";
		for ($i=0; $i < count($datares); $i++) {
			if ($datares[$i]->id == $roomid) {
				$room_data = $datares[$i];
			}
		}

//		print "<pre>";	print_r($room_data);	print "</pre> "; die();

		$data['datapost'] = $datapost;
		$data['project'] = $room_data;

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
		$data['content'] = $this->load->view("view_room_detail", $data, TRUE);
		$this->load->view("template", $data);
	}
	public function checkout()
	{
		$roomid = $this->uri->segment('3');
		
		$api_url = $this->config->item('api_url');

		$datapost_sess = $this->session->userdata();
		$datapost = $datapost_sess['datapost'];
		
//		print "<pre>";	print_r($datapost_sess);	print "</pre>";
		//$url = $api_url."booking/get_project";
		$url = $api_url."booking/get_room/".$datapost['prdproj']."?start_date=".$datapost['start_date']."&end_date=".$datapost['end_date']."&guest=".$datapost['guest']."&room_count=".$datapost['room_count'];
/*print $url;
print "<hr/>";*/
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

		$room_data = "";
		for ($i=0; $i < count($datares); $i++) {
			if ($datares[$i]->id == $roomid) {
				$room_data = $datares[$i];
			}
		}

//		print "<pre>";	print_r($room_data);	print "</pre> "; die();
//		print "<pre>";	print_r($resultArray);	print "</pre> "; die();


		$data['datapost'] = $datapost;
		$data['project'] = $room_data;

//////////////////// DATA ADDITIONAL ROOM /////////////////////////////////
		if($this->session->userdata('token') != "")
		{
			$url = $api_url."setting/additional?id_room=".$roomid."&start_date=".$datapost['start_date']."&end_date=".$datapost['end_date']."&room_count=".$datapost['room_count'];

			$ch=curl_init($url);

			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
			curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
			curl_setopt($ch, CURLOPT_POST, 0);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.$this->session->userdata('token')));

			$resultJson = curl_exec($ch);
			$httpCode = curl_getinfo($ch);
			curl_close($ch);

			$resultArray = json_decode($resultJson);
			$datares = $resultArray->data;
			$data['additional'] = $datares;
			
//			print "<pre>";	print_r($resultArray);	print "</pre> "; die();
		}
//////////////////// END ADDITIONAL ROOM /////////////////////////////////

//////////////////// DATA PROFILE /////////////////////////////////
		if($this->session->userdata('token') != "")
		{
			$url = $api_url."users/profile";

			$ch=curl_init($url);

			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
			curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
			curl_setopt($ch, CURLOPT_POST, 0);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.$this->session->userdata('token')));

			$resultJson = curl_exec($ch);
			$httpCode = curl_getinfo($ch);
			curl_close($ch);

			$resultArray = json_decode($resultJson);
			$datares = $resultArray->data;
			$data['profile'] = $datares;
		}
/*		print "<pre>";	print_r($this->session->userdata());	print "</pre>";
		print "<pre>";	print_r($datares);	print "</pre>";*/
//////////////////// END DATA PROFILE /////////////////////////////////

//////////////////// DATA ADDITIONAL /////////////////////////////////
/*		if($this->session->userdata('token') != "")
		{
			$url = $api_url."booking/display_price?id_room=".$roomid."&date_start=".$datapost['start_date']."&date_end=".$datapost['end_date']."&room_count=".$datapost['room_count'];

			$ch=curl_init($url);

			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
			curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
			curl_setopt($ch, CURLOPT_POST, 0);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.$this->session->userdata('token')));

			$resultJson = curl_exec($ch);
			$httpCode = curl_getinfo($ch);
			curl_close($ch);

			$resultArray = json_decode($resultJson);
			$datares = $resultArray->data;
			$data['additional_price'] = $datares;
		}
//		print "<pre>";	print_r($datares);	print "</pre>"; die();*/
//////////////////// END DATA ADDITIONAL /////////////////////////////////

//		print "<pre>";	print_r($room_data);	print "</pre> "; die();

		$data["js"] = '
		<script type="text/javascript">
		$(document).ready(function ($) {

			$( "#otherbook_form" ).hide( "slow" );
			
			$( "#selfbook" ).click(function() {
			  $( "#otherbook_form" ).hide( "slow" );
			});
			$( "#otherbook" ).click(function() {
			  $( "#otherbook_form" ).show( "slow" );
			});

		});
		</script>
		<script>
		function myFunction() {
		  let text = "Are you sure want to proceed the payment ?";
		  if (confirm(text) == true)
		  {
		    location.href = "'.base_url('payment').'";
		  }
		}
		</script>
		';
		
		$datapostsubmit = $this->input->post();
		$datapost_n = array_merge($datapost,$datapostsubmit);
		/*$this->session->set_userdata(array("datapost" => $datapost_n));*/
		$data['datapost'] = $datapost_n;
		
		$this->session->unset_userdata("datapost2");
		
		if($datapostsubmit)
		{
			$datapostsubmit['roomid'] = $roomid;
			$this->session->set_userdata('datapost2', $datapostsubmit);

//////////////////// DATA ADDITIONAL /////////////////////////////////
		if($this->session->userdata('token') != "")
		{
			$url = $api_url."booking/display_price?id_room=".$roomid."&start_date=".$datapost['start_date']."&end_date=".$datapost['end_date']."&room_count=".$datapost['room_count']."&upgrade_to_family_suite=".@$datapostsubmit['upgrade_to_family_suite']."&basic=".@$datapostsubmit['basic']."&basic_with_amenities=".@$datapostsubmit['basic_with_amenities']."&basic_complete=".@$datapostsubmit['basic_complete']."&breakfast=".@$datapostsubmit['breakfast']."&laundry=".@$datapostsubmit['laundry']."&airport_transfer=".@$datapostsubmit['airport_transfer']."&watersport_package=".@$datapostsubmit['watersport_package']."&free_night=".@$datapostsubmit['free_night']."&extra_bed=".@$datapostsubmit['extra_bed'];
//print "<br/><br/><br/><br/>".$url;
			$ch=curl_init($url);

			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
			curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
			curl_setopt($ch, CURLOPT_POST, 0);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.$this->session->userdata('token')));

			$resultJson = curl_exec($ch);
			$httpCode = curl_getinfo($ch);
			curl_close($ch);

			$resultArray = json_decode($resultJson);
			if(isset($resultArray->data))
			{
				$datares = $resultArray->data;
			}
			else
			{
				$datares = "0";
				$data['additional_price_message'] = $resultArray->message;
			}
			$data['additional_price'] = $datares;
		}
//		print "<pre>";	print_r($resultArray);	print "</pre>";
//////////////////// END DATA ADDITIONAL /////////////////////////////////

			$data['content'] = $this->load->view("view_room_checkout_process", $data, TRUE);
		}
		else
		{
			$data['content'] = $this->load->view("view_room_checkout", $data, TRUE);
		}
		$this->load->view("template", $data);
	}
	function cari_project()
	{

	}
}
