<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Villa_payment Controller
 *
 * Dedicated booking creation & Xendit payment processing controller for
 * Anagata Villa Tanah Lot — completely separated from hotel Payment controller.
 *
 * Consumes:
 * - POST booking_villa/create (application/json)
 * - POST booking_villa/pay    (id, method, type=web)
 * - GET  booking_villa/list   (pending ownership verification)
 */
class Villa_payment extends MY_Controller
{
    /** Allowed Xendit payment methods (uppercase per booking_villa/pay contract) */
    private const ALLOWED_METHODS = [
        'BCA', 'BRI', 'BNI', 'MANDIRI', 'PERMATA', 'BSI', 'CIMB', 'BJB', 'SAMPOERNA', 'BNC', 'QRIS', 'CC',
    ];

    public function __construct()
    {
        parent::__construct();
        $this->guard_villa_available();
    }

    /**
     * Create Anagata Villa booking and initiate Xendit payment.
     */
    public function index()
    {
        if (!$this->get_auth_token()) {
            redirect(base_url('login'));
            return;
        }

        $methodRaw = $this->input->post('method');
        if ($methodRaw === null || $methodRaw === '') {
            $methodRaw = $this->input->get('method');
        }
        $method = strtoupper(trim((string) $methodRaw));

        if ($method === '' || !in_array($method, self::ALLOWED_METHODS, true)) {
            $this->session->set_flashdata('villa_payment_error', 'Please select a valid payment method before proceeding.');
            redirect(base_url('villa_payment_methods'));
            return;
        }

        $paymentData = $this->session->userdata('villa_payment_data');
        if (!is_array($paymentData)) {
            redirect(base_url('villa'));
            return;
        }

        $searchParams = $paymentData['search_params'] ?? null;
        $details = $paymentData['details'] ?? null;
        if (!is_array($searchParams) || !is_array($details)) {
            redirect(base_url('villa'));
            return;
        }

        $dateStart = trim((string) ($searchParams['start_date'] ?? ''));
        $dateEnd = trim((string) ($searchParams['end_date'] ?? ''));
        if ($dateStart === '' || $dateEnd === '') {
            redirect(base_url('villa'));
            return;
        }

        $adult = max(1, (int) ($searchParams['adult'] ?? 4));
        $child = max(0, (int) ($searchParams['children'] ?? 0));
        $freeNight = max(0, (int) ($details['free_night'] ?? 0));
        $breakfast = max(0, (int) ($details['breakfast'] ?? 0));
        $extraBed = max(0, (int) ($details['extra_bed'] ?? 0));
        $avanza = max(0, (int) ($details['airport_transfer_avanza'] ?? 0));
        $hiace = max(0, (int) ($details['airport_transfer_hiace'] ?? 0));

        $hasTransfer = ($avanza > 0 || $hiace > 0);
        $flightNumber = $hasTransfer ? trim((string) ($details['flight_number'] ?? '')) : '';
        $pickupDate = $hasTransfer ? trim((string) ($details['pickup_date'] ?? $dateStart)) : '';
        $pickupTime = $hasTransfer ? trim((string) ($details['pickup_time'] ?? '14:00')) : '';

        $checkin = trim((string) ($details['checkin'] ?? '14:00'));
        $checkout = trim((string) ($details['checkout'] ?? '12:00'));

        $notesParts = [];
        if (!empty($details['notes'])) {
            $notesParts[] = trim((string) $details['notes']);
        }
        if (((int) ($details['bookfor'] ?? 1)) === 2) {
            $guestInfo = array_filter([
                !empty($details['customer_name_guest']) ? 'Guest: ' . trim((string) $details['customer_name_guest']) : '',
                !empty($details['id_ktp_guest']) ? 'ID: ' . trim((string) $details['id_ktp_guest']) : '',
                !empty($details['email_guest']) ? 'Email: ' . trim((string) $details['email_guest']) : '',
                !empty($details['phone_guest']) ? 'Phone: ' . trim((string) $details['phone_guest']) : '',
            ]);
            if (!empty($guestInfo)) {
                $notesParts[] = '[Booking for another person — ' . implode(', ', $guestInfo) . ']';
            }
        }
        $notes = implode(' ', $notesParts);

        $special = is_array($details['special_requests'] ?? null) ? $details['special_requests'] : [];
        $specialJson = [
            'early_checkin' => !empty($special['early_checkin']),
            'late_checkout' => !empty($special['late_checkout']),
            'honeymoon'     => !empty($special['honeymoon']),
            'birthday'      => !empty($special['birthday']),
        ];

        // Exact JSON contract matching POST /api/v1/booking_villa/create
        $bookingPayload = [
            'date_start'              => $dateStart,
            'date_end'                => $dateEnd,
            'adult'                   => $adult,
            'child'                   => $child,
            'free_night'              => $freeNight,
            'breakfast'               => $breakfast,
            'extra_bed'               => $extraBed,
            'airport_transfer_avanza' => $avanza,
            'airport_transfer_hiace'  => $hiace,
            'flight_number'           => $flightNumber,
            'pickup_date'             => $pickupDate,
            'pickup_time'             => $pickupTime,
            'checkin'                 => $checkin,
            'checkout'                => $checkout,
            'notes'                   => $notes,
            'json'                    => $specialJson,
        ];

        // 1. Create Villa Booking
        try {
            $bookingResponse = $this->apiclient->post_json('booking_villa/create', $bookingPayload);
        } catch (Exception $e) {
            log_message('error', 'Villa booking create exception: ' . $e->getMessage());
            $this->session->set_flashdata('villa_payment_error', 'Unable to connect to the villa booking service. Please try again later.');
            redirect(base_url('villa_payment_methods'));
            return;
        }

        $isCreateError = is_object($bookingResponse) && isset($bookingResponse->status)
            && ($bookingResponse->status === false || $bookingResponse->status === 0 || $bookingResponse->status === '0');

        $bookingId = is_object($bookingResponse)
            ? ($bookingResponse->id ?? ($bookingResponse->data->id ?? ($bookingResponse->booking_id ?? null)))
            : null;

        if ($isCreateError || !$bookingId) {
            log_message('error', 'Villa booking create failed: ' . json_encode($bookingResponse));
            $this->session->set_flashdata(
                'villa_payment_error',
                'Failed to create villa booking: ' . $this->extract_api_error($bookingResponse)
            );
            redirect(base_url('villa_payment_methods'));
            return;
        }

        // 2. Initiate Xendit Payment (POST booking_villa/pay with id, method, type=web)
        try {
            $paymentResponse = $this->apiclient->post('booking_villa/pay', [
                'id'     => $bookingId,
                'method' => $method,
                'type'   => 'web',
            ]);
        } catch (Exception $e) {
            log_message('error', 'Villa booking pay exception: ' . $e->getMessage());
            $this->session->set_flashdata('mybooking_error', 'Villa booking #' . $bookingId . ' was created, but payment gateway connection failed. You can retry payment from My Booking.');
            $this->clear_villa_booking_session();
            redirect(base_url('mybooking?tab=villa'));
            return;
        }

        $paymentUrl = $this->extract_payment_url($paymentResponse);
        if ($paymentUrl !== null) {
            $this->clear_villa_booking_session();
            redirect($paymentUrl);
            return;
        }

        log_message('error', 'Villa booking pay failed: ' . json_encode($paymentResponse));
        $this->clear_villa_booking_session();
        $this->session->set_flashdata(
            'mybooking_error',
            'Villa booking #' . $bookingId . ' was created, but payment page could not be generated (' . $this->extract_api_error($paymentResponse) . '). Please select a payment method from My Booking.'
        );
        redirect(base_url('mybooking?tab=villa'));
    }

    /**
     * Switch Xendit payment method for an existing pending Anagata Villa booking.
     */
    public function change_method()
    {
        if (!$this->get_auth_token()) {
            redirect(base_url('login'));
            return;
        }

        if (strtoupper((string) $this->input->method(true)) !== 'POST') {
            redirect(base_url('mybooking?tab=villa'));
            return;
        }

        $bookingId = trim((string) $this->input->post('booking_id'));
        $method = strtoupper(trim((string) $this->input->post('method')));

        if ($bookingId === '') {
            $this->session->set_flashdata('mybooking_error', 'Villa booking ID is required to change the payment method.');
            redirect(base_url('mybooking?tab=villa'));
            return;
        }

        if ($method === '' || !in_array($method, self::ALLOWED_METHODS, true)) {
            $this->session->set_flashdata('villa_payment_error', 'Please select a valid payment method before proceeding.');
            redirect(base_url('villa_payment_methods/pending/' . rawurlencode($bookingId)));
            return;
        }

        // Verify ownership and pending status via booking_villa/list
        try {
            $listResponse = $this->apiclient->get('booking_villa/list');
        } catch (Exception $e) {
            log_message('error', 'Change villa payment method list check exception: ' . $e->getMessage());
            $this->session->set_flashdata('villa_payment_error', 'Unable to connect to the villa booking service. Please try again later.');
            redirect(base_url('villa_payment_methods/pending/' . rawurlencode($bookingId)));
            return;
        }

        if (is_object($listResponse) && isset($listResponse->status) && ($listResponse->status === false || $listResponse->status === 0 || $listResponse->status === '0')) {
            log_message('error', 'Change villa payment method list check error: ' . $this->extract_api_error($listResponse));
            $this->session->set_flashdata('villa_payment_error', 'Failed to verify villa booking status: ' . $this->extract_api_error($listResponse));
            redirect(base_url('villa_payment_methods/pending/' . rawurlencode($bookingId)));
            return;
        }

        $matchedBooking = null;
        $bookings = $listResponse->data ?? [];
        if (is_array($bookings)) {
            foreach ($bookings as $item) {
                $itemId = is_object($item) ? (string) ($item->id ?? ($item->id_booking ?? '')) : '';
                if ($itemId !== '' && $itemId === $bookingId) {
                    $matchedBooking = $item;
                    break;
                }
            }
        }

        if (!$matchedBooking || !$this->is_villa_booking_pending($matchedBooking)) {
            $this->session->set_flashdata('mybooking_error', 'This villa booking is no longer pending and its payment method cannot be changed.');
            redirect(base_url('mybooking?tab=villa'));
            return;
        }

        // Re-initiate Xendit payment with newly selected payment channel
        try {
            $paymentResponse = $this->apiclient->post('booking_villa/pay', [
                'id'     => $bookingId,
                'method' => $method,
                'type'   => 'web',
            ]);
        } catch (Exception $e) {
            log_message('error', 'Change villa payment method pay exception: ' . $e->getMessage());
            $this->session->set_flashdata('villa_payment_error', 'Unable to connect to the payment service. Please try again later.');
            redirect(base_url('villa_payment_methods/pending/' . rawurlencode($bookingId)));
            return;
        }

        $paymentUrl = $this->extract_payment_url($paymentResponse);
        if ($paymentUrl !== null) {
            redirect($paymentUrl);
            return;
        }

        log_message('error', 'Change villa payment method pay failed: ' . json_encode($paymentResponse));
        $this->session->set_flashdata(
            'villa_payment_error',
            'Failed to generate payment page: ' . $this->extract_api_error($paymentResponse)
        );
        redirect(base_url('villa_payment_methods/pending/' . rawurlencode($bookingId)));
    }

    /**
     * Clear temporary Anagata Villa session keys without touching hotel or car sessions.
     */
    private function clear_villa_booking_session(): void
    {
        $this->session->unset_userdata([
            'villa_search_params',
            'villa_room_data',
            'villa_booking_details',
            'villa_payment_data',
        ]);
    }
}
