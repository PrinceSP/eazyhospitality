<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Villa_payment_methods Controller
 *
 * Dedicated payment method selection controller for Anagata Villa Tanah Lot
 * (Xendit payment gateway) — separated from hotel Payment_methods.
 */
class Villa_payment_methods extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->guard_villa_available();
    }

    /**
     * Step 3: Display Xendit payment methods for a new villa booking.
     */
    public function index()
    {
        if (!$this->get_auth_token()) {
            redirect(base_url('login'));
            return;
        }

        $paymentData = $this->session->userdata('villa_payment_data');
        if (!is_array($paymentData) || empty($paymentData['price_data'])) {
            redirect(base_url('villa'));
            return;
        }

        $data['is_pending'] = false;
        $data['payment'] = $paymentData;
        $data['payment_error'] = $this->session->flashdata('villa_payment_error');
        $data['page_title'] = 'Choose Payment Method — Anagata Villa | Eazy Hospitality';
        $data['page_description'] = 'Complete payment for your Anagata Villa Tanah Lot stay.';

        $data['content'] = $this->load->view('villa/payment_methods', $data, true);
        $this->load->view('withoutfoothead', $data);
    }

    /**
     * Display Xendit payment methods to switch payment channel for an existing
     * pending Anagata Villa booking from My Booking.
     *
     * @param string|null $bookingId
     */
    public function pending($bookingId = null)
    {
        if (!$this->get_auth_token()) {
            redirect(base_url('login'));
            return;
        }

        $bookingId = trim((string) ($bookingId ?? ''));
        if ($bookingId === '') {
            $this->session->set_flashdata('mybooking_error', 'Invalid villa booking ID.');
            redirect(base_url('mybooking?tab=villa'));
            return;
        }

        try {
            $response = $this->apiclient->get('booking_villa/list');
        } catch (Exception $e) {
            log_message('error', 'Pending villa booking fetch exception: ' . $e->getMessage());
            $this->session->set_flashdata('mybooking_error', 'Unable to connect to the villa booking service. Please try again later.');
            redirect(base_url('mybooking?tab=villa'));
            return;
        }

        if (is_object($response) && isset($response->status) && ($response->status === false || $response->status === 0 || $response->status === '0')) {
            log_message('error', 'Pending villa booking fetch API error: ' . $this->extract_api_error($response));
            $this->session->set_flashdata('mybooking_error', 'Failed to verify villa booking details: ' . $this->extract_api_error($response));
            redirect(base_url('mybooking?tab=villa'));
            return;
        }

        $bookings = $response->data ?? [];
        $matchedBooking = null;
        if (is_array($bookings)) {
            foreach ($bookings as $item) {
                $itemId = is_object($item) ? (string) ($item->id ?? ($item->id_booking ?? '')) : '';
                if ($itemId !== '' && $itemId === $bookingId) {
                    $matchedBooking = $item;
                    break;
                }
            }
        }

        if (!$matchedBooking) {
            $this->session->set_flashdata('mybooking_error', 'Pending Anagata Villa booking was not found.');
            redirect(base_url('mybooking?tab=villa'));
            return;
        }

        if (!$this->is_villa_booking_pending($matchedBooking)) {
            $this->session->set_flashdata('mybooking_error', 'Payment method can only be changed while a villa booking is still pending.');
            redirect(base_url('mybooking?tab=villa'));
            return;
        }

        $dateStart = (string) ($matchedBooking->date_start ?? '-');
        $dateEnd = (string) ($matchedBooking->date_end ?? '-');

        $data['is_pending'] = true;
        $data['pending_booking'] = [
            'booking_id'    => $bookingId,
            'name'          => (string) ($matchedBooking->name ?? $matchedBooking->villa_name ?? 'Anagata Villa Tanah Lot'),
            'room_type'     => (string) ($matchedBooking->room_type ?? 'Private Pool Villa (1 Unit)'),
            'date_start'    => $dateStart,
            'date_end'      => $dateEnd,
            'nights'        => $this->calculate_booking_duration($dateStart, $dateEnd, 1),
            'customer_name' => (string) ($matchedBooking->customer_name ?? $this->session->userdata('customer_name') ?? '-'),
            'purchased_on'  => (string) ($matchedBooking->purchased_on ?? $matchedBooking->created_at ?? '-'),
            'price'         => (float) ($matchedBooking->price ?? $matchedBooking->total ?? 0),
        ];
        $data['payment_error'] = $this->session->flashdata('villa_payment_error');
        $data['page_title'] = 'Change Payment Method — Anagata Villa | Eazy Hospitality';
        $data['page_description'] = 'Update payment method for your pending Anagata Villa booking.';

        $data['content'] = $this->load->view('villa/payment_methods', $data, true);
        $this->load->view('withoutfoothead', $data);
    }
}
