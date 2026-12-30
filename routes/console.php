<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Kirim reminder maintenance setiap hari jam 07:00 pagi
// Mengingatkan maintenance yang jatuh tempo dalam 7 hari ke depan
Schedule::command('notifikasi:reminder-maintenance --hari=7')
    ->dailyAt('07:00')
    ->withoutOverlapping()
    ->appendOutputTo(storage_path('logs/maintenance-reminder.log'));

// Kirim reminder peminjaman setiap hari jam 07:30 pagi
// Mengingatkan peminjaman yang jatuh tempo dalam 3 hari ke depan + yang sudah terlambat
Schedule::command('notifikasi:reminder-peminjaman --hari=3')
    ->dailyAt('07:30')
    ->withoutOverlapping()
    ->appendOutputTo(storage_path('logs/peminjaman-reminder.log'));
