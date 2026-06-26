<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Kirim laporan otomatis ke email pemilik (19240787@bsi.ac.id)
// Setiap hari Senin jam 08:00 → laporan mingguan
Schedule::command('report:send week')->weeklyOn(1, '08:00');

// Setiap tanggal 1 jam 08:00 → laporan bulanan
Schedule::command('report:send month')->monthlyOn(1, '08:00');
