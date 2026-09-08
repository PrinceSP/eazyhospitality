<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * ApiClient Library
 *
 * A centralized library to handle all external API communications.
 * Simplifies cURL requests and automates authentication headers.
 */
class ApiClient
{
    protected $CI;
    protected $api_url;
    protected static $request_cache = [];

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->api_url = $this->CI->config->item('api_url');
    }

    /**
     * Clear the in-memory request-level cache
     */
    public static function clear_request_cache()
    {
        self::$request_cache = [];
    }

    /**
     * Send a GET request with optional caching
     */
    public function get($endpoint, $params = [], $cache_seconds = 0)
    {
        $cache_key = 'api_cache_' . md5($endpoint . serialize($params));

        // 1. Check in-memory request cache first (0ms overhead)
        if (isset(self::$request_cache[$cache_key])) {
            return self::$request_cache[$cache_key];
        }

        // 2. Check session cache if specified
        if ($cache_seconds > 0) {
            $cached = $this->CI->session->userdata($cache_key);
            if ($cached && (time() - $cached['time'] < $cache_seconds)) {
                self::$request_cache[$cache_key] = $cached['data'];
                return $cached['data'];
            }
        }

        $url = $this->build_url($endpoint, $params);
        $response = $this->request('GET', $url);

        if ($response && isset($response->data)) {
            self::$request_cache[$cache_key] = $response;

            if ($cache_seconds > 0) {
                $this->CI->session->set_userdata($cache_key, [
                    'time' => time(),
                    'data' => $response
                ]);
            }
        }

        return $response;
    }

    /**
     * Send a POST request
     */
    public function post($endpoint, $data = [])
    {
        self::clear_request_cache();
        $url = $this->api_url . $endpoint;
        return $this->request('POST', $url, $data);
    }

    /**
     * Send a PUT request
     */
    public function put($endpoint, $data = [])
    {
        self::clear_request_cache();
        $url = $this->api_url . $endpoint;
        return $this->request('PUT', $url, $data);
    }

    /**
     * Send a PATCH request
     */
    public function patch($endpoint, $data = [])
    {
        self::clear_request_cache();
        $url = $this->api_url . $endpoint;
        return $this->request('PATCH', $url, $data);
    }

    /**
     * Core request handler
     */
    private function request($method, $url, $data = null)
    {
        $ch = curl_init($url);
        $headers = [];

        // Add Authorization header if token exists
        $token = $this->CI->session->userdata('token');
        if ($token) {
            $headers[] = 'Authorization: Bearer ' . $token;
        }

        $curlOptions = [
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 10, // 10 second timeout
            CURLOPT_CONNECTTIMEOUT => 5, // 5 second connection timeout
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
        ];

        if ($method !== 'GET' && !empty($data)) {
            if ($method === 'POST') {
                $curlOptions[CURLOPT_POST] = 1;
            }
            $curlOptions[CURLOPT_POSTFIELDS] = is_array($data) ? http_build_query($data) : $data;
        }

        curl_setopt_array($ch, $curlOptions);
        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            log_message('error', 'API Client Error: ' . $error);
            return (object)['status' => 0, 'message' => 'Connection Error: ' . $error];
        }

        $decoded = json_decode($response);
        if (json_last_error() !== JSON_ERROR_NONE) {
            log_message('error', 'API Client JSON Decode Error: ' . json_last_error_msg() . ' | Response: ' . substr($response, 0, 100));
            return (object)['status' => 0, 'message' => 'Invalid Response Format'];
        }

        return $decoded;
    }

    /**
     * Build URL with query parameters
     */
    private function build_url($endpoint, $params)
    {
        $url = $this->api_url . $endpoint;
        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }
        return $url;
    }
}
