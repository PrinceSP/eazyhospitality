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
     * Send a POST request (form-urlencoded)
     */
    public function post($endpoint, $data = [])
    {
        self::clear_request_cache();
        $url = $this->api_url . $endpoint;
        return $this->request('POST', $url, $data);
    }

    /**
     * Send a POST request with a JSON payload (Content-Type: application/json)
     */
    public function post_json($endpoint, $data = [])
    {
        self::clear_request_cache();
        $url = $this->api_url . $endpoint;
        $jsonPayload = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return $this->request('POST', $url, $jsonPayload, ['Content-Type: application/json']);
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
     * Download a binary/PDF file from an absolute URL using the active session Bearer token.
     * Supports optional ?token= query parameter fallback for legacy Sails download routes.
     *
     * @param string $url
     * @param bool   $appendTokenQuery
     * @return array{http_code: int, content_type: string, content_disposition: string, location: string, body: string, error: string}
     */
    public function download_file(string $url, bool $appendTokenQuery = false): array
    {
        $token = $this->CI->session->userdata('token');
        $targetUrl = $url;
        if ($appendTokenQuery && !empty($token)) {
            $separator = (strpos($targetUrl, '?') === false) ? '?' : '&';
            $targetUrl .= $separator . 'token=' . rawurlencode((string) $token);
        }

        $headers = [
            'Accept: application/pdf, application/octet-stream, application/json, */*',
        ];
        if (!empty($token)) {
            $headers[] = 'Authorization: Bearer ' . $token;
        }

        $contentType = '';
        $contentDisposition = '';
        $location = '';

        $ch = curl_init($targetUrl);
        $curlOptions = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_TIMEOUT        => 45,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_HEADERFUNCTION => static function ($curl, string $headerLine) use (&$contentType, &$contentDisposition, &$location): int {
                $len = strlen($headerLine);
                $parts = explode(':', $headerLine, 2);
                if (count($parts) === 2) {
                    $name = strtolower(trim($parts[0]));
                    $value = trim($parts[1]);
                    if ($name === 'content-type') {
                        $contentType = $value;
                    } elseif ($name === 'content-disposition') {
                        $contentDisposition = $value;
                    } elseif ($name === 'location') {
                        $location = $value;
                    }
                }
                return $len;
            },
        ];
        $this->apply_tls_options($curlOptions);
        curl_setopt_array($ch, $curlOptions);

        $body = curl_exec($ch);
        $error = curl_error($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($error) {
            log_message('error', 'API Client Download Error: ' . $error);
        }

        return [
            'http_code'           => $httpCode,
            'content_type'        => $contentType,
            'content_disposition' => $contentDisposition,
            'location'            => $location,
            'body'                => is_string($body) ? $body : '',
            'error'               => $error,
        ];
    }

    /**
     * Core request handler
     */
    private function request($method, $url, $data = null, $extraHeaders = [])
    {
        $ch = curl_init($url);
        $headers = array_merge([
            'Accept: application/json',
        ], $extraHeaders);

        // Add Authorization header if token exists
        $token = $this->CI->session->userdata('token');
        if ($token) {
            $headers[] = 'Authorization: Bearer ' . $token;
        }

        $curlOptions = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 30, // 30 second timeout (allows payment gateway calls)
            CURLOPT_CONNECTTIMEOUT => 5, // 5 second connection timeout
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
        ];
        $this->apply_tls_options($curlOptions);

        if ($method !== 'GET' && $data !== null && $data !== []) {
            if ($method === 'POST') {
                $curlOptions[CURLOPT_POST] = 1;
            }
            $curlOptions[CURLOPT_POSTFIELDS] = is_array($data) ? http_build_query($data) : $data;
        }

        curl_setopt_array($ch, $curlOptions);
        $response = curl_exec($ch);
        $error = curl_error($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($error) {
            log_message('error', 'API Client Error: ' . $error);
            return (object)['status' => 0, 'http_code' => $httpCode, 'message' => 'Connection Error: ' . $error];
        }

        $decoded = json_decode($response);
        if (json_last_error() !== JSON_ERROR_NONE) {
            $trimmed = trim((string) $response);
            log_message(
                'error',
                'API Client JSON Decode Error (HTTP ' . $httpCode . '): ' . json_last_error_msg()
                . ' | URL: ' . $url
                . ' | Response: ' . substr($trimmed, 0, 500)
            );

            $isHtml = stripos($trimmed, '<html') !== false || stripos($trimmed, '<!doctype') !== false;
            if (!$isHtml && $trimmed !== '' && strlen($trimmed) <= 200) {
                $errorMessage = $trimmed;
            } elseif (defined('ENVIRONMENT') && ENVIRONMENT === 'development' && $trimmed !== '') {
                $plain = trim(preg_replace('/\s+/', ' ', strip_tags($trimmed)));
                $errorMessage = 'Invalid Response Format (HTTP ' . $httpCode . '): ' . substr($plain, 0, 200);
            } else {
                $errorMessage = 'Invalid Response Format' . ($httpCode ? ' (HTTP ' . $httpCode . ')' : '');
            }

            return (object)['status' => 0, 'http_code' => $httpCode, 'message' => $errorMessage];
        }

        if (!is_object($decoded) && !is_array($decoded)) {
            $msg = (is_string($decoded) && trim($decoded) !== '')
                ? trim($decoded)
                : 'Unexpected API response' . ($httpCode ? ' (HTTP ' . $httpCode . ')' : '');
            return (object)['status' => 0, 'http_code' => $httpCode, 'message' => $msg];
        }

        return $decoded;
    }

    /**
     * Enforce strict TLS certificate verification on outbound cURL requests,
     * falling back to PHP's openssl.cafile when curl.cainfo is not configured (e.g. XAMPP).
     *
     * @param array<int, mixed> $curlOptions
     * @return void
     */
    private function apply_tls_options(array &$curlOptions): void
    {
        $curlOptions[CURLOPT_SSL_VERIFYPEER] = true;
        $curlOptions[CURLOPT_SSL_VERIFYHOST] = 2;

        $curlCaInfo = trim((string) ini_get('curl.cainfo'));
        if ($curlCaInfo === '' || !is_readable($curlCaInfo)) {
            $openSslCaFile = trim((string) ini_get('openssl.cafile'));
            if ($openSslCaFile !== '' && is_readable($openSslCaFile)) {
                $curlOptions[CURLOPT_CAINFO] = $openSslCaFile;
            }
        }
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
