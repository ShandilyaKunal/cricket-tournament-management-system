<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/* 🏏 MATCH AUTO LIVE SCHEDULER */
Schedule::command('matchfixtures:update-live')->everyMinute();
