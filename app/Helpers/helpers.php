<?php

use App\Helpers\CurrencyHelper;

if (!function_exists('formatRupiah')) {
    /**
     * Format price to Indonesian Rupiah
     *
     * @param float $amount
     * @return string
     */
    function formatRupiah($amount)
    {
        return CurrencyHelper::formatRupiah($amount);
    }
}

if (!function_exists('formatUSDToIDR')) {
    /**
     * Convert USD to IDR and format
     *
     * @param float $usdAmount
     * @return string
     */
    function formatUSDToIDR($usdAmount)
    {
        return CurrencyHelper::formatUSDToIDR($usdAmount);
    }
}

if (!function_exists('__')) {
    /**
     * Translate the given message (Laravel's trans helper)
     * This is already available in Laravel, but ensuring it exists
     */
}

if (!function_exists('trans')) {
    /**
     * Translate the given message
     * This is already available in Laravel, but ensuring it exists
     */
}