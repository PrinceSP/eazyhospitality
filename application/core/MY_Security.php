<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Extended Security class supporting CSRF validation via both POST body
 * and the X-CSRF-TOKEN HTTP request header (for JSON / fetch API calls).
 */
#[AllowDynamicProperties]
class MY_Security extends CI_Security
{
    /**
     * Verify CSRF token on POST requests, accepting either the standard POST
     * form field or an X-CSRF-TOKEN header for AJAX/JSON endpoints.
     *
     * @return CI_Security
     */
    public function csrf_verify()
    {
        if (strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET')) !== 'POST') {
            return $this->csrf_set_cookie();
        }

        if ($exclude_uris = config_item('csrf_exclude_uris')) {
            $uri = load_class('URI', 'core');
            foreach ($exclude_uris as $excluded) {
                if (preg_match('#^' . $excluded . '$#i' . (UTF8_ENABLED ? 'u' : ''), $uri->uri_string())) {
                    return $this;
                }
            }
        }

        $submittedToken = null;
        if (isset($_POST[$this->_csrf_token_name]) && is_string($_POST[$this->_csrf_token_name])) {
            $submittedToken = $_POST[$this->_csrf_token_name];
        } elseif (!empty($_SERVER['HTTP_X_CSRF_TOKEN']) && is_string($_SERVER['HTTP_X_CSRF_TOKEN'])) {
            $submittedToken = trim($_SERVER['HTTP_X_CSRF_TOKEN']);
        }

        $cookieToken = isset($_COOKIE[$this->_csrf_cookie_name]) && is_string($_COOKIE[$this->_csrf_cookie_name])
            ? $_COOKIE[$this->_csrf_cookie_name]
            : null;

        $valid = ($submittedToken !== null && $cookieToken !== null && hash_equals($cookieToken, $submittedToken));

        unset($_POST[$this->_csrf_token_name]);

        if (config_item('csrf_regenerate')) {
            unset($_COOKIE[$this->_csrf_cookie_name]);
            $this->_csrf_hash = null;
        }

        $this->_csrf_set_hash();
        $this->csrf_set_cookie();

        if ($valid !== true) {
            $this->csrf_show_error();
        }

        log_message('info', 'CSRF token verified');
        return $this;
    }

    /**
     * Return a JSON 403 response for AJAX/JSON clients on CSRF mismatch.
     *
     * @return void
     */
    public function csrf_show_error()
    {
        $isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
            || (!empty($_SERVER['CONTENT_TYPE']) && stripos($_SERVER['CONTENT_TYPE'], 'application/json') !== false)
            || (!empty($_SERVER['HTTP_ACCEPT']) && stripos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false && stripos($_SERVER['HTTP_ACCEPT'], 'text/html') === false);

        if ($isAjax) {
            header('HTTP/1.1 403 Forbidden', true, 403);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'Invalid or expired security token. Please refresh the page and try again.']);
            exit;
        }

        parent::csrf_show_error();
    }
}
