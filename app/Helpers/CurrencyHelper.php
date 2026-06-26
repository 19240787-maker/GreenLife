<?php

namespace App\Helpers;

class CurrencyHelper
{
    /**
     * Format price to Indonesian Rupiah
     *
     * @param float $amount
     * @return string
     */
    public static function formatRupiah($amount)
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    /**
     * Convert USD to IDR (approximate rate)
     * In production, you should use a real exchange rate API
     *
     * @param float $usdAmount
     * @return float
     */
    public static function convertToIDR($usdAmount)
    {
        // Approximate exchange rate: 1 USD = 15,000 IDR
        // In production, use real-time exchange rates
        $exchangeRate = 15000;
        return $usdAmount * $exchangeRate;
    }

    /**
     * Format USD price to IDR
     *
     * @param float $usdAmount
     * @return string
     */
    public static function formatUSDToIDR($usdAmount)
    {
        $idrAmount = self::convertToIDR($usdAmount);
        return self::formatRupiah($idrAmount);
    }
}