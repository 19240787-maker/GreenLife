<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class CurrencyServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Register Blade directive for Rupiah formatting
        Blade::directive('rupiah', function ($expression) {
            return "<?php echo 'Rp ' . number_format(($expression), 0, ',', '.'); ?>";
        });

        // Register global helper functions
        if (!function_exists('formatRupiah')) {
            function formatRupiah($amount) {
                return 'Rp ' . number_format($amount, 0, ',', '.');
            }
        }

        if (!function_exists('usdToIdr')) {
            function usdToIdr($usdAmount) {
                return $usdAmount * 15000; // 1 USD = 15,000 IDR
            }
        }

        if (!function_exists('formatUSDToIDR')) {
            function formatUSDToIDR($usdAmount) {
                $idrAmount = $usdAmount * 15000;
                return 'Rp ' . number_format($idrAmount, 0, ',', '.');
            }
        }
    }
}
