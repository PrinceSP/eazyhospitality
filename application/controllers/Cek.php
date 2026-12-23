<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cek extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
	}

	public function index()
	{
		$data["num_rooms"] = $this->input->post('room_count');
		$data["num_adults"] = $this->input->post('adult');

		$projectResponse = $this->apiclient->get("booking/get_project", [], 300); // Cache for 5 minutes
		$datares = $projectResponse->data ?? [];
		
		$projectid = $this->uri->segment('3');
		if ((string) $projectid === '8') {
			redirect($this->is_villa_coming_soon() ? base_url('#hotels') : base_url('villa'));
			return;
		}
		$project_data = "";
		foreach ($datares as $project) {
			if ($project->id == $projectid) {
				$project_data = $project;
				break;
			}
		}
		if (empty($project_data)) {
			redirect(base_url());
			return;
		}
		if (stripos((string) ($project_data->name ?? ''), 'villa') !== false) {
			redirect($this->is_villa_coming_soon() ? base_url('#hotels') : base_url('villa'));
			return;
		}

		$data['project'] = $project_data;
		$data['projectId'] = $projectid;

		$data["js"] = '
		<script src="' . base_url() . 'asset/js/jquery.sliderPro.min.js"> </script>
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
		<script src="' . base_url() . 'asset/js/infobox.js"> </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/polyfill/3.27.4/polyfill.min.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=' . $this->config->item('google_maps_api_key') . '&libraries=places&v=weekly&callback=startInitMap" async defer></script>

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
		<script src="' . base_url() . 'asset/js/jquery.validate.js"> </script>

		';
		$data['content'] = $this->load->view("search_room", $data, TRUE);
		$this->load->view("template", $data);
	}

	public function room()
	{
		$datapost = $this->input->post();
		$this->session->set_userdata(array("datapost" => $datapost));
		
		$params = [
			"start_date" => $datapost["start_date"],
			"end_date" => $datapost["end_date"],
			"guest" => ($datapost['adult'] + $datapost['children']),
			"room_count" => $datapost['room_count']
		];

		$data['js'] = '
    <script>
      $("input.date-pick").datepicker({
          startDate: "now()"
      });
    </script>
		<script>
    $("#tekan").click(function(){
      if($("#checkout").val() != $("#checkin").val()){
        $("#myform").submit();
      }
    });
		</script>
		';
		
		$isToken = $this->session->userdata('token');
		$data['datapost'] = $datapost;
		
		$roomResponse = $this->apiclient->get("booking/get_room/" . $datapost['prdproj'], $params);
		$data['room'] = $roomResponse->data ?? [];
		
		$data['content'] = $this->load->view($isToken == "" ? "unauthorized" : "list_room", $isToken == "" ? [] : $data, TRUE);
		$this->load->view($isToken == "" ? "withoutfoothead" : "template", $data);
	}

	public function checkout()
	{
		$roomid = $this->uri->segment('3');
		$datapost = $this->session->userdata('datapost');

		$roomParams = [
			'start_date' => $datapost['start_date'],
			'end_date' => $datapost['end_date'],
			'guest' => ($datapost['adult'] + $datapost['children']),
			'room_count' => $datapost['room_count']
		];

		$roomResponse = $this->apiclient->get("booking/get_room/" . $datapost['prdproj'], $roomParams);
		$roomData = $roomResponse->data ?? [];

		$room_data = null;
		foreach ($roomData as $room) {
			if ($room->id == $roomid) {
				$room_data = $room;
				break;
			}
		}

		$data['datapost'] = $datapost;
		$data['project'] = $room_data;

		$additionalParams = [
			'id_room' => $roomid,
			'start_date' => $datapost['start_date'],
			'end_date' => $datapost['end_date'],
			'room_count' => $datapost['room_count']
		];
		$additionalResponse = $this->apiclient->get("setting/additional", $additionalParams);
		$data['additional'] = $additionalResponse->data ?? [];

		$profileResponse = $this->apiclient->get("users/profile");
		$data['profile'] = $profileResponse->data ?? [];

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
  		    location.href = "' . base_url('payment') . '";
  		  }
  		}
			function goToPayment() {
				return location.href = "' . base_url('payment_methods') . '"
			}
		</script>
		';

		$datapostsubmit = $this->input->post();
		$datapost_n = array_merge($datapost, $datapostsubmit);
		$data['datapost'] = $datapost_n;
		$this->session->unset_userdata("datapost2");

		if ($datapostsubmit) {
			$datapostsubmit['roomid'] = $roomid;
			$this->session->set_userdata('datapost2', $datapostsubmit);
			
			$priceParams = [
				'id_room' => $roomid,
				'start_date' => $datapost['start_date'],
				'end_date' => $datapost['end_date'],
				'room_count' => $datapost['room_count'],
				'free_night' => $datapostsubmit["free_night"]
			];

			$optionalParams = ['breakfast', 'extra_bed', 'extra_single_bed', 'upgrade_to_family_suite'];
			foreach ($optionalParams as $param) {
				if (isset($datapostsubmit[$param])) {
					$priceParams[$param] = $datapostsubmit[$param];
				}
			}

			$priceResponse = $this->apiclient->get("booking/display_price", $priceParams);
			
			if (isset($priceResponse->data)) {
				$data['additional_price'] = $priceResponse->data;
				$this->session->set_userdata('payment_data', [
					'room' => $room_data,
					'additional_price' => $priceResponse->data,
					'datapost' => $datapost_n,
				]);
			} else {
				$data['additional_price_message'] = $priceResponse->message ?? 'Unknown error';
			}
			$data['content'] = $this->load->view("review_order", $data, TRUE);
		} else {
			$priceParams = [
				'id_room' => $roomid,
				'start_date' => $datapost['start_date'],
				'end_date' => $datapost['end_date'],
				'room_count' => $datapost['room_count']
			];
			$priceResponse = $this->apiclient->get("booking/display_price", $priceParams);
			$data['adds'] = $priceResponse->data ?? [];
			$data['content'] = $this->load->view("fill_in_details", $data, TRUE);
		}
		$this->load->view("template", $data);
	}
}
