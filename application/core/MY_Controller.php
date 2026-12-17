<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Base Controller for Eazy Hospitality Application
 *
 * Provides PHP 8.2 dynamic property deprecation immunity (#[AllowDynamicProperties]),
 * common view rendering wrapper, standardized JSON responses, and centralized
 * authentication / session guards.
 */
#[AllowDynamicProperties]
class MY_Controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Render an inner view wrapped inside a layout template.
     *
     * @param string $view   The view name (e.g. 'home', 'login', 'search_room')
     * @param array  $data   Data passed to both the inner view and the layout
     * @param string $layout Layout template view name (default: 'template')
     * @return void
     */
    protected function render_view(string $view, array $data = [], string $layout = 'template'): void
    {
        $data['content'] = $this->load->view($view, $data, true);
        $this->load->view($layout, $data);
    }

    /**
     * Guard route by ensuring an active user session/token exists.
     * Redirects to the specified path if unauthenticated.
     *
     * @param string $redirect Destination path if unauthenticated (default: 'login')
     * @return string The authenticated user token
     */
    protected function require_auth(string $redirect = 'login'): string
    {
        $token = $this->session->userdata('token');
        if (empty($token)) {
            redirect($redirect);
            exit;
        }
        return (string) $token;
    }

    /**
     * Get the active session token, or null if unauthenticated.
     *
     * @return string|null
     */
    protected function get_auth_token(): ?string
    {
        $token = $this->session->userdata('token');
        return !empty($token) ? (string) $token : null;
    }

    /**
     * Send a standardized JSON HTTP response.
     *
     * @param mixed $data        Data payload to encode as JSON
     * @param int   $status_code HTTP status code (default: 200)
     * @return void
     */
    protected function json_response(mixed $data, int $status_code = 200): void
    {
        $this->output
            ->set_status_header($status_code)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    /**
     * Extract a readable error message from varied backend API error response shapes.
     *
     * @param mixed $response
     * @return string
     */
    protected function extract_api_error($response): string
    {
        if (is_string($response) && trim($response) !== '') {
            return trim($response);
        }

        if (is_object($response)) {
            if (!empty($response->message) && is_string($response->message)) {
                return trim($response->message);
            }
            if (isset($response->data) && is_object($response->data) && !empty($response->data->message) && is_string($response->data->message)) {
                return trim($response->data->message);
            }
            if (!empty($response->problems) && is_array($response->problems)) {
                return implode('; ', array_map('strval', $response->problems));
            }
            if (!empty($response->details) && is_string($response->details)) {
                return trim($response->details);
            }
            if (!empty($response->error) && is_string($response->error)) {
                return trim($response->error);
            }
        }

        return 'Unknown error';
    }

    /**
     * Extract and validate a hosted payment gateway URL from a backend API response.
     * Supports Midtrans/MHI (payment_page_url) and Xendit (invoice_url, payment_page_url, url).
     *
     * @param mixed $response
     * @return string|null
     */
    protected function extract_payment_url($response): ?string
    {
        $url = null;
        if (is_object($response)) {
            $candidates = [
                $response->payment_page_url ?? null,
                $response->invoice_url ?? null,
                $response->checkout_url ?? null,
                $response->redirect_url ?? null,
                $response->url ?? null,
            ];
            if (isset($response->data) && is_object($response->data)) {
                $candidates[] = $response->data->payment_page_url ?? null;
                $candidates[] = $response->data->invoice_url ?? null;
                $candidates[] = $response->data->checkout_url ?? null;
                $candidates[] = $response->data->redirect_url ?? null;
                $candidates[] = $response->data->url ?? null;
            }
            foreach ($candidates as $candidate) {
                if (is_string($candidate) && trim($candidate) !== '') {
                    $url = $candidate;
                    break;
                }
            }
        }

        if (!is_string($url)) {
            return null;
        }

        $url = trim($url);
        if ($url === '' || !preg_match('#^https?://#i', $url) || !filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        return $url;
    }

    /**
     * Determine whether a room booking list item is still pending payment.
     *
     * @param mixed $booking
     * @return bool
     */
    protected function is_room_booking_pending($booking): bool
    {
        if (!is_object($booking)) {
            return false;
        }

        return strcasecmp(trim((string) ($booking->active ?? '')), 'Open') === 0;
    }

    /**
     * Determine whether a villa booking list item is still pending payment.
     * Supports both active ("Open") and Xendit transaction_status ("PENDING", "UNPAID", "OPEN").
     *
     * @param mixed $booking
     * @return bool
     */
    protected function is_villa_booking_pending($booking): bool
    {
        if (!is_object($booking)) {
            return false;
        }

        $activeStr = trim((string) ($booking->active ?? ''));
        if ($activeStr !== '') {
            if (strcasecmp($activeStr, 'Open') === 0 || strcasecmp($activeStr, 'Pending') === 0) {
                return true;
            }
            if (in_array(strtolower($activeStr), ['settled', 'paid', 'cancelled', 'expired', '0', 'false'], true)) {
                return false;
            }
        }

        $rawStatus = strtoupper(trim((string) ($booking->transaction_status ?? ($booking->status ?? ''))));
        if (in_array($rawStatus, ['SETTLED', 'SETTLEMENT', 'PAID', 'CAPTURE', 'SUCCESS', 'COMPLETED', 'CONFIRMED', 'CANCELLED', 'CANCELED', 'EXPIRED', 'FAILED'], true)) {
            return false;
        }

        if (in_array($rawStatus, ['PENDING', 'OPEN', 'UNPAID', 'WAITING'], true)) {
            return true;
        }

        if (isset($booking->active) && ($booking->active === 0 || $booking->active === '0' || $booking->active === false)) {
            return false;
        }

        return $rawStatus === '' && $activeStr === '';
    }

    /**
     * Determine whether a car rental booking list item is still pending payment.
     *
     * @param mixed $booking
     * @return bool
     */
    protected function is_car_booking_pending($booking): bool
    {
        if (!is_object($booking)) {
            return false;
        }

        $rawStatus = strtoupper(trim((string) ($booking->transaction_status ?? '')));
        if ($rawStatus === '' && isset($booking->status) && is_string($booking->status)) {
            $rawStatus = strtoupper(trim($booking->status));
        }
        if ($rawStatus === '' && isset($booking->active) && is_string($booking->active) && !is_numeric($booking->active)) {
            $rawStatus = strtoupper(trim($booking->active));
        }

        if (in_array($rawStatus, ['SETTLED', 'SETTLEMENT', 'PAID', 'CAPTURE', 'SUCCESS', 'COMPLETED', 'CONFIRMED', 'CANCELLED', 'CANCELED', 'EXPIRED', 'FAILED'], true)) {
            return false;
        }

        if (isset($booking->active) && ($booking->active === 0 || $booking->active === '0' || $booking->active === false)) {
            return false;
        }

        return true;
    }

    /**
     * Compute a positive booking duration (in days/nights) between two dates safely.
     *
     * @param string|null $dateStart
     * @param string|null $dateEnd
     * @param int         $minDays
     * @return int
     */
    protected function calculate_booking_duration(?string $dateStart, ?string $dateEnd, int $minDays = 1): int
    {
        if (empty($dateStart) || empty($dateEnd)) {
            return $minDays;
        }

        try {
            $start = new DateTime($dateStart);
            $end = new DateTime($dateEnd);
            $diff = $end->diff($start);
            $days = (int) ($diff->days ?: $diff->d);
            return max($minDays, $days);
        } catch (Exception $e) {
            return $minDays;
        }
    }
}
