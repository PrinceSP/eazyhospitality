<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Apiclient Library
 *
 * A centralized library to handle all external API communications.
 * Simplifies cURL requests and automates authentication headers.
 */
class Apiclient
{
    protected $CI;
    protected $api_url;
    protected static $request_cache = [];

    /**
     * Public, non-user-specific GET endpoints safe to share across visitors via file cache.
     */
    protected static $shared_cache_endpoints = [
        'booking/get_project',
    ];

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

        $useSharedCache = ($cache_seconds > 0) && $this->is_shared_cache_endpoint((string) $endpoint);
        $staleSharedData = null;

        // 2. Check shared file cache for public catalog endpoints (avoids per-visitor cold API roundtrips)
        if ($useSharedCache) {
            $shared = $this->read_shared_cache($cache_key, (int) $cache_seconds);
            if ($shared['fresh']) {
                self::$request_cache[$cache_key] = $shared['data'];
                return $shared['data'];
            }
            $staleSharedData = $shared['stale'];
        }

        // 3. Check per-session cache if specified
        if ($cache_seconds > 0) {
            $cached = $this->CI->session->userdata($cache_key);
            if ($cached && (time() - $cached['time'] < $cache_seconds)) {
                self::$request_cache[$cache_key] = $cached['data'];
                return $cached['data'];
            }
        }

        $url = $this->build_url($endpoint, $params);
        $response = $this->request('GET', $url);

        $isSuccessResponse = is_object($response)
            && isset($response->data)
            && (!isset($response->http_code) || (int) $response->http_code < 400)
            && (!isset($response->status) || (
                $response->status !== false
                && $response->status !== 0
                && $response->status !== '0'
                && (!is_numeric($response->status) || (int) $response->status < 400)
            ));

        if ($isSuccessResponse) {
            self::$request_cache[$cache_key] = $response;

            // Avoid caching empty list responses so transient/empty searches stay fresh
            $hasCacheableData = !is_array($response->data) || !empty($response->data);
            if ($cache_seconds > 0 && $hasCacheableData) {
                if ($useSharedCache) {
                    $this->write_shared_cache($cache_key, $response);
                }
                $this->CI->session->set_userdata($cache_key, [
                    'time' => time(),
                    'data' => $response
                ]);
            }
        } elseif ($staleSharedData !== null) {
            // Fall back to stale public catalog cache if the upstream API is transiently unreachable
            self::$request_cache[$cache_key] = $staleSharedData;
            return $staleSharedData;
        }

        return $response;
    }

    /**
     * Check whether an endpoint is allowlisted for cross-visitor shared file caching.
     */
    private function is_shared_cache_endpoint(string $endpoint): bool
    {
        $normalized = trim($endpoint, '/');
        return in_array($normalized, self::$shared_cache_endpoints, true);
    }

    /**
     * Resolve the file path inside application/cache for a shared cache entry.
     */
    private function get_shared_cache_path(string $cache_key): string
    {
        $cacheDir = rtrim(APPPATH . 'cache', '/\\');
        return $cacheDir . DIRECTORY_SEPARATOR . 'api_shared_' . md5($cache_key) . '.json';
    }

    /**
     * Read a shared file cache entry, returning both fresh hits and up-to-24h stale fallback data.
     *
     * @return array{fresh: bool, data: mixed, stale: mixed}
     */
    private function read_shared_cache(string $cache_key, int $ttl): array
    {
        $path = $this->get_shared_cache_path($cache_key);
        if (!is_file($path) || !is_readable($path)) {
            return ['fresh' => false, 'data' => null, 'stale' => null];
        }

        $raw = @file_get_contents($path);
        if (!is_string($raw) || $raw === '') {
            return ['fresh' => false, 'data' => null, 'stale' => null];
        }

        $decoded = json_decode($raw);
        if (!is_object($decoded) || !isset($decoded->time, $decoded->data)) {
            return ['fresh' => false, 'data' => null, 'stale' => null];
        }

        $age = time() - (int) $decoded->time;
        if ($age >= 0 && $age < $ttl) {
            return ['fresh' => true, 'data' => $decoded->data, 'stale' => $decoded->data];
        }

        $stale = ($age >= 0 && $age < 86400) ? $decoded->data : null;
        return ['fresh' => false, 'data' => null, 'stale' => $stale];
    }

    /**
     * Atomically write a public catalog response to application/cache.
     */
    private function write_shared_cache(string $cache_key, $data): void
    {
        $path = $this->get_shared_cache_path($cache_key);
        $dir = dirname($path);
        if (!is_dir($dir) || !is_writable($dir)) {
            return;
        }

        $payload = json_encode(
            ['time' => time(), 'data' => $data],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );
        if (!is_string($payload)) {
            return;
        }

        $tmpPath = $path . '.' . getmypid() . '.' . mt_rand(1000, 9999) . '.tmp';
        if (@file_put_contents($tmpPath, $payload, LOCK_EX) !== false) {
            if (!@rename($tmpPath, $path)) {
                @unlink($tmpPath);
            }
        }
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
        curl_setopt_array($ch, [
            CURLOPT_SSL_VERIFYPEER => 0,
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
        ]);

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
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_ENCODING => '', // Accept gzip/deflate from upstream API
            CURLOPT_TIMEOUT => 30, // 30 second timeout (allows payment gateway calls)
            CURLOPT_CONNECTTIMEOUT => 5, // 5 second connection timeout
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
        ];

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

        if ($httpCode >= 400) {
            log_message(
                'error',
                'API Client HTTP ' . $httpCode . ' | ' . $method . ' ' . $url
                . ' | Response: ' . substr(trim((string) $response), 0, 500)
            );
            if (is_object($decoded) && !isset($decoded->http_code)) {
                $decoded->http_code = $httpCode;
            }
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
