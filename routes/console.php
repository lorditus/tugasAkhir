<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Jalankan pengecekan pengingat tenggat tugas & latihan setiap jam
Schedule::command('app:send-deadline-reminders --hours=24')
    ->hourly()
    ->withoutOverlapping();
