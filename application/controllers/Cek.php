<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cek extends CI_Controller {
  public function __construct()
  {
    parent::__construct();
  	$this->load->library('loginen');
  }

	public function index(){
		$api_url = $this->config->item('api_url');
		$url = $api_url."booking/get_project";
		$ch=curl_init($url);

    $data["num_rooms"] = $this->input->post('room_count');
    $data["num_adults"] = $this->input->post('adult');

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
		<script src="'.base_url().'/asset/js/infobox.js"> </script>
    <script src="https://polyfill.io/v3/polyfill.min.js?features=default"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCVc_GacSPnRmWmk6kLkgatL3kmE_Pvh40&libraries=places&v=weekly&callback=initMap('.$projectid.')" async defer/>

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

	public function room(){
		$datapost = $this->input->post();
		$this->session->set_userdata(array("datapost" => $datapost));
		$api_url = $this->config->item('api_url');
		$url = $api_url."booking/get_room/".$datapost['prdproj']."?start_date=".$datapost["start_date"]."&end_date=".$datapost["end_date"]."&guest=".($datapost['adult']+$datapost['children'])."&room_count=".$datapost['room_count'];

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

		$data['js'] = '
    <!-- Date and time pickers -->
    <script>
      $("input.date-pick").datepicker({
          startDate: "now()"
      });
    </script>
		<!-- Check box and radio style iCheck -->
		<script>
    $("#tekan").click(function(){
      if($("#checkout").val() != $("#checkin").val()){
        $("#myform").submit();
      }
    });
		</script>
		';
    $isToken = $this->session->userdata('token') ;
		$data['datapost'] = $datapost;
		$data['room'] = $makeApiRequest($url,$this->session->userdata('token'));
		$data['content'] = $this->load->view($isToken == "" ? "unauthorized": "view_room", $isToken == "" ? [] : $data, TRUE);
		$this->load->view($isToken == "" ? "withoutfoothead" : "template", $data);
	}

  public function checkout(){
    $roomid = $this->uri->segment('3');
    $api_url = $this->config->item('api_url');
    $datapost = $this->session->userdata('datapost');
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

    $roomUrl = "{$api_url}booking/get_room/{$datapost['prdproj']}?start_date={$datapost['start_date']}&end_date={$datapost['end_date']}&guest=" . ($datapost['adult'] + $datapost['children']) . "&room_count={$datapost['room_count']}";
    $roomData = $makeApiRequest($roomUrl, $this->session->userdata('token'));

    $room_data = null;
    foreach ($roomData as $room) {
      if ($room->id == $roomid) {
        $room_data = $room;
        break;
      }
    }

    $data['datapost'] = $datapost;
    $data['project'] = $room_data;

    $additionalUrl = "{$api_url}setting/additional?id_room={$roomid}&start_date={$datapost['start_date']}&end_date={$datapost['end_date']}&room_count={$datapost['room_count']}";
    $data['additional'] = $makeApiRequest($additionalUrl, $this->session->userdata('token'));

    $profileUrl = "{$api_url}users/profile";
    $data['profile'] = $makeApiRequest($profileUrl, $this->session->userdata('token'));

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
    $datapost_n = array_merge($datapost, $datapostsubmit);
    $data['datapost'] = $datapost_n;
    $this->session->unset_userdata("datapost2");
    if ($datapostsubmit) {
      // print_r($datapostsubmit);
      $datapostsubmit['roomid'] = $roomid;
      $this->session->set_userdata('datapost2', $datapostsubmit);

      $displayPriceUrl = "{$api_url}booking/display_price?id_room={$roomid}&start_date={$datapost['start_date']}&end_date={$datapost['end_date']}&room_count={$datapost['room_count']}&free_night={$datapostsubmit["free_night"]}";

      $optionalParams = [
        'breakfast',
        'extra_bed',
        'extra_single_bed',
        'upgrade_to_family_suite'
      ];

      // Loop through the optional parameters and add them to the URL if they exist
      foreach ($optionalParams as $param) {
        if (isset($datapostsubmit[$param])) {
          $displayPriceUrl .= "&{$param}=" . $datapostsubmit[$param];
        }
      }
      // print_r($displayPriceUrl);
      $additionalPriceResponse = $makeApiRequest($displayPriceUrl, $this->session->userdata('token'));

      // print_r($displayPriceUrl);
      if (isset($additionalPriceResponse)) {
        $data['additional_price'] = $additionalPriceResponse;
      } else {
        $data['additional_price_message'] = $additionalPriceResponse->message;
      }
      $data['content'] = $this->load->view("view_room_checkout_process", $data, TRUE);
    } else {
      $displayPriceUrl = "{$api_url}booking/display_price?id_room={$roomid}&start_date={$datapost['start_date']}&end_date={$datapost['end_date']}&room_count={$datapost['room_count']}";
      $data['adds'] = $makeApiRequest($displayPriceUrl, $this->session->userdata('token'));
      $data['content'] = $this->load->view("view_room_checkout", $data, TRUE);
    }
    $this->load->view("template", $data);
  }
}
