<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Format Helper
 *
 * Helpers for currency formatting and number conversion.
 */

if (!function_exists('parseRupiahToNumber')) {
    /**
     * Parse a formatted Rupiah string into an integer
     *
     * @param string|null $rupiahString
     * @return int
     */
    function parseRupiahToNumber($rupiahString)
    {
        if (!$rupiahString) {
            return 0;
        }
        $clean = preg_replace('/[^\d]/', '', $rupiahString);
        return intval($clean) ?: 0;
    }
}

if (!function_exists('formatRupiah')) {
    /**
     * Format a numeric amount as Indonesian Rupiah (Rp)
     *
     * @param mixed $amount
     * @return string
     */
    function formatRupiah($amount)
    {
        $numericAmount = floatval($amount);
        if (!is_numeric($numericAmount)) {
            return (string)$amount;
        }
        return "Rp" . number_format($numericAmount, 0, ',', '.');
    }
}

if (!function_exists('e')) {
    /**
     * Escape a string safely for HTML body or attribute output.
     *
     * @param mixed $value
     * @return string
     */
    function e($value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('safe_url')) {
    /**
     * Validate an HTTP(S) or root-relative URL and escape it for HTML attributes.
     * Rejects javascript:, data:, vbscript:, and control characters.
     *
     * @param mixed  $url
     * @param string $fallback
     * @return string
     */
    function safe_url($url, string $fallback = '#'): string
    {
        $raw = trim((string) ($url ?? ''));
        if ($raw === '' || preg_match('/[\x00-\x1F\x7F]/', $raw)) {
            return e($fallback);
        }
        if (preg_match('#^https?://#i', $raw) && filter_var($raw, FILTER_VALIDATE_URL)) {
            return e($raw);
        }
        if (strpos($raw, '/') === 0 && strpos($raw, '//') !== 0) {
            return e($raw);
        }
        return e($fallback);
    }
}

if (!function_exists('csrf_field')) {
    /**
     * Render the hidden CSRF input field when CodeIgniter CSRF protection is enabled.
     *
     * @return string
     */
    function csrf_field(): string
    {
        $CI =& get_instance();
        if (!isset($CI->security) || !config_item('csrf_protection')) {
            return '';
        }
        $name = htmlspecialchars((string) $CI->security->get_csrf_token_name(), ENT_QUOTES, 'UTF-8');
        $hash = htmlspecialchars((string) $CI->security->get_csrf_hash(), ENT_QUOTES, 'UTF-8');
        return '<input type="hidden" name="' . $name . '" value="' . $hash . '">';
    }
}
