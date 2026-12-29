<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Automated background command schedules
Schedule::command('data:move-notif --today --sync')->hourly();
Schedule::command('data:jobs-summary')->dailyAt('00:05');
Schedule::command('data:jobs-summary-2')->dailyAt('00:15');
Schedule::command('data:jobs-summary-jukir-month')->dailyAt('00:30');
Schedule::command('summary:weekly')->dailyAt('01:00');
Schedule::command('summary:init-month')->monthlyOn(1, '00:05');
Schedule::command('summary:auto-lock')->monthlyOn(1, '01:30');
Schedule::command('data:delete-notif')->weekly();
Schedule::command('pdp:retention-cleanup')->weekly();
