<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Car_payment extends MY_Controller {

	public function index()
	{
		if (!$this->session->userdata('token')) {
			redirect(base_url('login'));
			return;
		}

		if (strtoupper((string) $this->input->method(TRUE)) !== 'POST') {
			redirect(base_url('car_rental/car_payment_methods'));
			return;
		}

		$method = strtolower(trim((string) $this->input->post('method')));
		$allowedMethods = ['bri', 'bni', 'mandiri', 'permata', 'bsi', 'cimb', 'qris', 'cc'];

		if ($method === '' || !in_array($method, $allowedMethods, true)) {
			$this->session->set_flashdata('payment_error', 'Please select a valid payment method before proceeding.');
			redirect(base_url('car_rental/car_payment_methods'));
			return;
		}

		$paymentData = $this->session->userdata('car_payment_data');
		if (!$paymentData) {
			redirect(base_url('car_rental'));
			return;
		}

		$selected = $paymentData['selected'] ?? null;
		$details  = $paymentData['details'] ?? null;

		if (!is_array($selected) || !is_array($details)) {
			redirect(base_url('car_rental'));
			return;
		}

		$searchParams = isset($selected['search_params']) && is_array($selected['search_params'])
			? $selected['search_params']
			: [];

		$mode      = (int) ($selected['mode'] ?? 1);
		$dateStart = $searchParams['date_start'] ?? '';
		$dateEnd   = $searchParams['date_end'] ?? $dateStart;
		$idCar     = $selected['id_car'] ?? null;
		$driver    = isset($selected['driver']) ? (int) $selected['driver'] : (($mode === 2) ? 0 : 1);

		if (empty($idCar) || empty($dateStart) || empty($dateEnd)) {
			redirect(base_url('car_rental'));
			return;
		}

		// Resolve guest ID Card / KTP safely (step 1 input -> session ktp -> profile API -> username -> fallback)
		$idKtpGuest = !empty($details['id_ktp_guest']) ? trim((string) $details['id_ktp_guest']) : '';
		if ($idKtpGuest === '') {
			$idKtpGuest = trim((string) ($this->session->userdata('ktp') ?? ''));
		}
		if ($idKtpGuest === '') {
			$profileResponse = $this->apiclient->get("users/profile");
			$profileKtp = trim((string) ($profileResponse->data->id_ktp ?? ''));
			if ($profileKtp !== '') {
				$this->session->set_userdata('ktp', $profileKtp);
				$idKtpGuest = $profileKtp;
			}
		}
		if ($idKtpGuest === '') {
			$idKtpGuest = trim((string) ($this->session->userdata('username') ?? ''));
		}
		if ($idKtpGuest === '') {
			$idKtpGuest = '-';
		}

		$customerNameGuest = !empty($details['customer_name_guest'])
			? trim((string) $details['customer_name_guest'])
			: (trim((string) ($this->session->userdata('customer_name') ?? '')) ?: '-');

		$emailGuest = !empty($details['email_guest'])
			? trim((string) $details['email_guest'])
			: (trim((string) ($this->session->userdata('email') ?? '')) ?: '-');

		$phoneGuest = !empty($details['phone_guest'])
			? trim((string) $details['phone_guest'])
			: (trim((string) ($this->session->userdata('phone_number') ?? '')) ?: '-');

		$pickupTime = !empty($details['pickup_time']) ? trim((string) $details['pickup_time']) : '10:00';

		// Prefer Step 1 coordinates over search coordinates and ensure non-empty numeric values
		$pickupLat = (isset($details['pickup_lat']) && $details['pickup_lat'] !== '')
			? $details['pickup_lat']
			: ((isset($searchParams['pickup_lat']) && $searchParams['pickup_lat'] !== '') ? $searchParams['pickup_lat'] : 0);
		$pickupLong = (isset($details['pickup_long']) && $details['pickup_long'] !== '')
			? $details['pickup_long']
			: ((isset($searchParams['pickup_long']) && $searchParams['pickup_long'] !== '') ? $searchParams['pickup_long'] : 0);

		$dropoffLat = (isset($details['dropoff_lat']) && $details['dropoff_lat'] !== '')
			? $details['dropoff_lat']
			: $pickupLat;
		$dropoffLong = (isset($details['dropoff_long']) && $details['dropoff_long'] !== '')
			? $details['dropoff_long']
			: $pickupLong;

		$pickupName = !empty($details['pickup_name'])
			? trim((string) $details['pickup_name'])
			: (!empty($searchParams['pickup_name']) ? trim((string) $searchParams['pickup_name']) : '-');

		$pickupDetailParts = [];
		if (!empty($details['pickup_location_notes'])) {
			$pickupDetailParts[] = trim((string) $details['pickup_location_notes']);
		} elseif (!empty($details['pickup_detail'])) {
			$pickupDetailParts[] = trim((string) $details['pickup_detail']);
		} elseif (!empty($searchParams['pickup_detail'])) {
			$pickupDetailParts[] = trim((string) $searchParams['pickup_detail']);
		}
		if (!empty($details['flight_details'])) {
			$pickupDetailParts[] = 'Flight: ' . trim((string) $details['flight_details']);
		}
		$pickupDetail = !empty($pickupDetailParts) ? implode(' | ', $pickupDetailParts) : '-';

		$dropoffName = !empty($details['dropoff_name'])
			? trim((string) $details['dropoff_name'])
			: '-';

		$dropoffDetail = !empty($details['dropoff_location_notes'])
			? trim((string) $details['dropoff_location_notes'])
			: (!empty($details['dropoff_detail']) ? trim((string) $details['dropoff_detail']) : '-');

		$bookfor = !empty($details['bookfor']) ? (int) $details['bookfor'] : 1;

		$notesParts = [];
		if (!empty($details['notes'])) {
			$notesParts[] = trim((string) $details['notes']);
		}
		if (!empty($details['flight_details'])) {
			$notesParts[] = '[Flight: ' . trim((string) $details['flight_details']) . ']';
		}
		if ($bookfor === 2) {
			$notesParts[] = '[Booking for: Another person]';
		}
		$notes = !empty($notesParts) ? implode(' ', $notesParts) : '-';

		// Build booking payload from session data (guarantee non-null, non-empty string values)
		$bookingData = [
			"mode"                => $mode,
			"date_start"          => $dateStart,
			"date_end"            => $dateEnd,
			"id_car"              => $idCar,
			"driver"              => $driver,
			"id_ktp_guest"        => $idKtpGuest,
			"customer_name_guest" => $customerNameGuest,
			"email_guest"         => $emailGuest,
			"phone_guest"         => $phoneGuest,
			"time"                => $pickupTime,
			"pickup_lat"          => $pickupLat,
			"pickup_long"         => $pickupLong,
			"pickup_name"         => $pickupName,
			"pickup_detail"       => $pickupDetail,
			"dropoff_lat"         => $dropoffLat,
			"dropoff_long"        => $dropoffLong,
			"dropoff_name"        => $dropoffName,
			"dropoff_detail"      => $dropoffDetail,
			"bookfor"             => $bookfor,
			"notes"               => $notes,
			"free_night"          => 0
		];

		if (!empty($details['flight_details'])) {
			$bookingData['flight_details'] = trim((string) $details['flight_details']);
		}

		if ($mode === 3) {
			$bookingData['from'] = !empty($details['from'])
				? trim((string) $details['from'])
				: ($pickupName !== '-' ? $pickupName : (!empty($searchParams['from']) ? trim((string) $searchParams['from']) : '-'));
			$bookingData['to'] = !empty($details['to'])
				? trim((string) $details['to'])
				: ($dropoffName !== '-' ? $dropoffName : (!empty($searchParams['to']) ? trim((string) $searchParams['to']) : ($pickupDetail !== '-' ? $pickupDetail : '-')));
		}

		// 1. Create Booking
		try {
			$bookingResponse = $this->apiclient->post("booking_car/create", $bookingData);
		} catch (Exception $e) {
			log_message('error', 'Car booking create exception: ' . $e->getMessage());
			show_error('Unable to connect to the booking service. Please try again later.', 500, 'Connection Error');
			return;
		}

		$booking_id = is_object($bookingResponse)
			? ($bookingResponse->id ?? ($bookingResponse->data->id ?? null))
			: null;

		if ($this->is_driver_unavailable_response($bookingResponse, $driver, $booking_id)) {
			log_message('info', 'Car booking blocked - driver unavailable from booking_car/create: ' . json_encode($bookingResponse));

			$carName = '';
			if (isset($selected['car_info']) && is_object($selected['car_info'])) {
				$carName = (string) ($selected['car_info']->car_name ?? '');
			}

			$unavailablePayload = [
				'car_name'   => $carName,
				'date_start' => $dateStart,
				'date_end'   => $dateEnd,
				'mode'       => $mode,
			];

			if ($this->input->is_ajax_request()) {
				$this->json_response([
					'status'             => 0,
					'driver_unavailable' => true,
					'title'              => 'Driver Availability',
					'data'               => $unavailablePayload,
				]);
				return;
			}

			$this->session->set_flashdata('driver_unavailable', $unavailablePayload);
			redirect(base_url('car_rental/car_payment_methods'));
			return;
		}

		if (!$booking_id) {
			log_message('error', 'Car booking create failed: ' . json_encode($bookingResponse));
			show_error(
				'Failed to create car booking: ' . $this->extract_api_error($bookingResponse),
				500,
				'Booking Creation Failed'
			);
			return;
		}

		// 2. Process Payment via booking_car/pay with booking_id + method
		try {
			$paymentResponse = $this->apiclient->post("booking_car/pay", [
				"id"     => $booking_id,
				"method" => $method
			]);
		} catch (Exception $e) {
			log_message('error', 'Car booking pay exception: ' . $e->getMessage());
			show_error('Unable to connect to the payment service. Please try again later.', 500, 'Connection Error');
			return;
		}

		$paymentUrl = $this->extract_payment_url($paymentResponse);

		if ($paymentUrl !== null) {
			// Clear car rental session data after successful payment
			$this->session->unset_userdata([
				'car_search_params',
				'car_selected',
				'car_booking_details',
				'car_payment_data'
			]);
			redirect($paymentUrl);
		} else {
			log_message('error', 'Car booking pay failed: ' . json_encode($paymentResponse));
			show_error(
				'Failed to generate payment page: ' . $this->extract_api_error($paymentResponse),
				500,
				'Payment Processing Failed'
			);
		}
	}

	/**
	 * Change the payment method for an existing pending car rental booking and
	 * redirect directly to the newly generated payment gateway URL.
	 */
	public function change_method()
	{
		if (!$this->session->userdata('token')) {
			redirect(base_url('login'));
			return;
		}

		if (strtoupper((string) $this->input->method(TRUE)) !== 'POST') {
			redirect(base_url('mybooking?tab=cars'));
			return;
		}

		$bookingId = trim((string) $this->input->post('booking_id'));
		$method = strtolower(trim((string) $this->input->post('method')));

		if ($bookingId === '') {
			$this->session->set_flashdata('mybooking_error', 'Car booking ID is required to change the payment method.');
			redirect(base_url('mybooking?tab=cars'));
			return;
		}

		$allowedMethods = ['bri', 'bni', 'mandiri', 'permata', 'bsi', 'cimb', 'qris', 'cc'];
		if ($method === '' || !in_array($method, $allowedMethods, true)) {
			$this->session->set_flashdata('payment_error', 'Please select a valid payment method before proceeding.');
			redirect(base_url('car_rental/pending_payment_methods/' . rawurlencode($bookingId)));
			return;
		}

		// Verify ownership and that the booking is still pending before regenerating payment
		try {
			$listResponse = $this->apiclient->get("booking_car/list");
		} catch (Exception $e) {
			log_message('error', 'Change car payment method list check exception: ' . $e->getMessage());
			$this->session->set_flashdata('payment_error', 'Unable to connect to the car rental service. Please try again later.');
			redirect(base_url('car_rental/pending_payment_methods/' . rawurlencode($bookingId)));
			return;
		}

		if (isset($listResponse->status) && $listResponse->status == 0) {
			log_message('error', 'Change car payment method list check error: ' . $this->extract_api_error($listResponse));
			$this->session->set_flashdata('payment_error', 'Failed to verify car booking status: ' . $this->extract_api_error($listResponse));
			redirect(base_url('car_rental/pending_payment_methods/' . rawurlencode($bookingId)));
			return;
		}

		$matchedCar = null;
		$carBookings = $listResponse->data ?? [];
		if (is_array($carBookings)) {
			foreach ($carBookings as $item) {
				$itemId = is_object($item) ? (string) ($item->id ?? ($item->id_booking ?? '')) : '';
				if ($itemId !== '' && $itemId === $bookingId) {
					$matchedCar = $item;
					break;
				}
			}
		}

		if (!$matchedCar || !$this->is_car_booking_pending($matchedCar)) {
			$this->session->set_flashdata('mybooking_error', 'This car booking is no longer pending and its payment method cannot be changed.');
			redirect(base_url('mybooking?tab=cars'));
			return;
		}

		// Re-initiate payment using the existing booking ID and newly chosen payment method
		try {
			$paymentResponse = $this->apiclient->post("booking_car/pay", [
				"id"     => $bookingId,
				"method" => $method
			]);
		} catch (Exception $e) {
			log_message('error', 'Change car payment method pay exception: ' . $e->getMessage());
			$this->session->set_flashdata('payment_error', 'Unable to connect to the payment service. Please try again later.');
			redirect(base_url('car_rental/pending_payment_methods/' . rawurlencode($bookingId)));
			return;
		}

		$paymentUrl = $this->extract_payment_url($paymentResponse);
		if ($paymentUrl !== null) {
			redirect($paymentUrl);
			return;
		}

		log_message('error', 'Change car payment method pay failed: ' . json_encode($paymentResponse));
		$this->session->set_flashdata('payment_error', 'Failed to generate payment page: ' . $this->extract_api_error($paymentResponse));
		redirect(base_url('car_rental/pending_payment_methods/' . rawurlencode($bookingId)));
	}

	/**
	 * Determine whether the booking_car/create API response indicates that no driver
	 * is available for the selected date (driver/drive property equals 0).
	 *
	 * Preserves normal self-drive bookings (requestedDriver === 0) that succeed with
	 * a booking ID and echo driver: 0 in the payload.
	 *
	 * @param mixed $response
	 * @param int   $requestedDriver 1 for driver-included bookings (Mode 1/3), 0 for self-drive (Mode 2)
	 * @param mixed $bookingId       Extracted booking ID, if present
	 * @return bool
	 */
	private function is_driver_unavailable_response($response, int $requestedDriver, $bookingId): bool
	{
		$driverFlag = null;

		if (is_object($response)) {
			if (property_exists($response, 'driver')) {
				$driverFlag = $response->driver;
			} elseif (property_exists($response, 'drive')) {
				$driverFlag = $response->drive;
			} elseif (isset($response->data) && is_object($response->data)) {
				if (property_exists($response->data, 'driver')) {
					$driverFlag = $response->data->driver;
				} elseif (property_exists($response->data, 'drive')) {
					$driverFlag = $response->data->drive;
				}
			}
		} elseif (is_array($response)) {
			if (array_key_exists('driver', $response)) {
				$driverFlag = $response['driver'];
			} elseif (array_key_exists('drive', $response)) {
				$driverFlag = $response['drive'];
			} elseif (isset($response['data']) && is_array($response['data'])) {
				if (array_key_exists('driver', $response['data'])) {
					$driverFlag = $response['data']['driver'];
				} elseif (array_key_exists('drive', $response['data'])) {
					$driverFlag = $response['data']['drive'];
				}
			}
		}

		if ($driverFlag === null) {
			return false;
		}

		$isZero = ($driverFlag === 0 || $driverFlag === '0' || $driverFlag === 0.0 || $driverFlag === false);
		if (!$isZero) {
			return false;
		}

		return ($requestedDriver === 1) || empty($bookingId);
	}
}

