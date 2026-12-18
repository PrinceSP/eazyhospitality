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
		
		$projectid = trim((string) ($this->uri->segment('3') ?? ''));
		if ($projectid === '' || !ctype_digit($projectid)) {
			redirect(base_url());
			return;
		}
		if ($projectid === '8') {
			redirect(base_url('villa'));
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
			redirect(base_url('villa'));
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
    <script src="https://maps.googleapis.com/maps/api/js?key=' . rawurlencode((string) $this->config->item('google_maps_api_key')) . '&libraries=places&v=weekly&callback=startInitMap" async defer></script>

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
		$rawPost = $this->input->post();
		$projectId = trim((string) ($rawPost['prdproj'] ?? ''));
		$startDate = trim((string) ($rawPost['start_date'] ?? ''));
		$endDate = trim((string) ($rawPost['end_date'] ?? ''));

		if ($projectId === '' || !ctype_digit($projectId) || $startDate === '' || $endDate === '') {
			redirect(base_url());
			return;
		}

		$adult = max(1, min(20, (int) ($rawPost['adult'] ?? 1)));
		$children = max(0, min(10, (int) ($rawPost['children'] ?? 0)));
		$roomCount = max(1, min(10, (int) ($rawPost['room_count'] ?? 1)));

		$datapost = [
			'start_date' => $startDate,
			'end_date'   => $endDate,
			'adult'      => $adult,
			'children'   => $children,
			'room_count' => $roomCount,
			'prdproj'    => $projectId,
			'prdprojnm'  => trim((string) ($rawPost['prdprojnm'] ?? '')),
			'prdprojloc' => trim((string) ($rawPost['prdprojloc'] ?? '')),
			'coverImage' => trim((string) ($rawPost['coverImage'] ?? '')),
		];
		$this->session->set_userdata(array("datapost" => $datapost));

		$params = [
			"start_date" => $startDate,
			"end_date"   => $endDate,
			"guest"      => ($adult + $children),
			"room_count" => $roomCount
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

		$roomResponse = $this->apiclient->get("booking/get_room/" . $projectId, $params);
		$data['room'] = $roomResponse->data ?? [];

		$data['content'] = $this->load->view($isToken == "" ? "unauthorized" : "list_room", $isToken == "" ? [] : $data, TRUE);
		$this->load->view($isToken == "" ? "withoutfoothead" : "template", $data);
	}

	public function checkout()
	{
		if (!$this->get_auth_token()) {
			redirect(base_url('login'));
			return;
		}

		$roomid = trim((string) ($this->uri->segment('3') ?? ''));
		$datapost = $this->session->userdata('datapost');
		$projectId = trim((string) ($datapost['prdproj'] ?? ''));

		if (
			!is_array($datapost)
			|| $projectId === ''
			|| !ctype_digit($projectId)
			|| $roomid === ''
			|| !preg_match('/^[a-zA-Z0-9_\-]+$/', $roomid)
		) {
			redirect(base_url());
			return;
		}

		$roomParams = [
			'start_date' => $datapost['start_date'],
			'end_date'   => $datapost['end_date'],
			'guest'      => ((int) ($datapost['adult'] ?? 1) + (int) ($datapost['children'] ?? 0)),
			'room_count' => (int) ($datapost['room_count'] ?? 1)
		];

		$roomResponse = $this->apiclient->get("booking/get_room/" . $projectId, $roomParams);
		$roomData = $roomResponse->data ?? [];

		$room_data = null;
		foreach ($roomData as $room) {
			if ((string) $room->id === $roomid) {
				$room_data = $room;
				break;
			}
		}

		if ($room_data === null) {
			redirect(base_url());
			return;
		}

		$data['datapost'] = $datapost;
		$data['project'] = $room_data;

		$additionalParams = [
			'id_room'    => $roomid,
			'start_date' => $datapost['start_date'],
			'end_date'   => $datapost['end_date'],
			'room_count' => (int) ($datapost['room_count'] ?? 1)
		];
		$additionalResponse = $this->apiclient->get("setting/additional", $additionalParams);
		$data['additional'] = $additionalResponse->data ?? [];

		$profileResponse = $this->apiclient->get("users/profile");
		$data['profile'] = $profileResponse->data ?? (object) [];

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
			function goToPayment() {
				return location.href = "' . base_url('payment_methods') . '";
			}
		</script>
		';

		$datapostsubmit = $this->input->post();
		$this->session->unset_userdata("datapost2");

		if (strtoupper((string) $this->input->method(TRUE)) === 'POST' && is_array($datapostsubmit) && !empty($datapostsubmit)) {
			$nights = $this->calculate_booking_duration((string) $datapost['start_date'], (string) $datapost['end_date'], 1);
			$datapostsubmit['free_night'] = max(0, min($nights, (int) ($datapostsubmit['free_night'] ?? 0)));
			$datapostsubmit['bookfor'] = ((int) ($datapostsubmit['bookfor'] ?? 1) === 2) ? 2 : 1;

			$optionalParams = ['breakfast', 'extra_bed', 'extra_single_bed', 'upgrade_to_family_suite'];
			foreach ($optionalParams as $param) {
				if (isset($datapostsubmit[$param])) {
					$datapostsubmit[$param] = max(0, min(100, (int) $datapostsubmit[$param]));
				}
			}

			$datapost_n = array_merge($datapost, $datapostsubmit);
			$data['datapost'] = $datapost_n;
			$datapostsubmit['roomid'] = $roomid;
			$this->session->set_userdata('datapost2', $datapostsubmit);

			$priceParams = [
				'id_room'    => $roomid,
				'start_date' => $datapost['start_date'],
				'end_date'   => $datapost['end_date'],
				'room_count' => (int) ($datapost['room_count'] ?? 1),
				'free_night' => $datapostsubmit["free_night"]
			];

			foreach ($optionalParams as $param) {
				if (isset($datapostsubmit[$param])) {
					$priceParams[$param] = $datapostsubmit[$param];
				}
			}

			$priceResponse = $this->apiclient->get("booking/display_price", $priceParams);

			if (isset($priceResponse->data)) {
				$data['additional_price'] = $priceResponse->data;
				$this->session->set_userdata('payment_data', [
					'room'             => $room_data,
					'additional_price' => $priceResponse->data,
					'datapost'         => $datapost_n,
				]);
			} else {
				$data['additional_price_message'] = $priceResponse->message ?? 'Unknown error';
			}
			$data['content'] = $this->load->view("review_order", $data, TRUE);
		} else {
			$priceParams = [
				'id_room'    => $roomid,
				'start_date' => $datapost['start_date'],
				'end_date'   => $datapost['end_date'],
				'room_count' => (int) ($datapost['room_count'] ?? 1)
			];
			$priceResponse = $this->apiclient->get("booking/display_price", $priceParams);
			$data['adds'] = $priceResponse->data ?? [];
			$data['content'] = $this->load->view("fill_in_details", $data, TRUE);
		}
		$this->load->view("template", $data);
	}
}
