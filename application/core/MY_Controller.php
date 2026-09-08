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
            ->set_status_code($status_code)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }
}
