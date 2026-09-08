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
