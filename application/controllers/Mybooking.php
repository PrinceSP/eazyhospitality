<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mybooking extends MY_Controller {

	public function index()
	{
		if (!$this->session->userdata('token')) {
			redirect(base_url('login'));
			return;
		}

		$data['room'] = [];
		$data['car'] = [];
		$data['room_error'] = null;
		$data['car_error'] = null;


		// Fetch room booking history
		try {
			$response = $this->apiclient->get("booking/list");
			if (isset($response->status) && $response->status == 0) {
				log_message('error', 'Room booking list API error: ' . ($response->message ?? 'Unknown error'));
				$data['room_error'] = $response->message ?? 'Failed to load room bookings.';
			} else {
				$data['room'] = $response->data ?? [];
			}
		} catch (Exception $e) {
			log_message('error', 'Room booking list exception: ' . $e->getMessage());
			$data['room_error'] = 'Unable to connect to the booking service. Please try again later.';
		}

		// Fetch car rental booking history
		try {
			$carResponse = $this->apiclient->get("booking_car/list");
			if (isset($carResponse->status) && $carResponse->status == 0) {
				log_message('error', 'Car booking list API error: ' . ($carResponse->message ?? 'Unknown error'));
				$data['car_error'] = $carResponse->message ?? 'Failed to load car rentals.';
			} else {
				$data['car'] = $carResponse->data ?? [];
			}
		} catch (Exception $e) {
			log_message('error', 'Car booking list exception: ' . $e->getMessage());
			$data['car_error'] = 'Unable to connect to the car rental service. Please try again later.';
		}

		$data['active_tab'] = ($this->input->get('tab') === 'cars') ? 'cars' : 'rooms';
		$data['flash_error'] = $this->session->flashdata('mybooking_error');
		$data['flash_success'] = $this->session->flashdata('mybooking_success');

		$data['content'] = $this->load->view("history", $data, TRUE);
		$this->load->view("template", $data);
	}

	public function booking_details()
	{
		if (!$this->session->userdata('token')) {
			redirect(base_url('login'));
			return;
		}

		$id = $this->uri->segment(3);
		if (empty($id)) {
			redirect(base_url('mybooking'));
			return;
		}

		$data["booking_id"] = $id;
		$data["status"] = $this->uri->segment(4);
		
		$response = $this->apiclient->get("booking/" . $id . "/detail");
		$data['room'] = $response->data ?? [];
		$data['content'] = $this->load->view("booking_details", $data, TRUE);
		$this->load->view("template", $data);
	}
}
