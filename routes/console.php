<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('telescope:prune --hours=48')->dailyAt('03:00');

/* the app timezone is utc, so the hour is set explicitly to keep the sms inside daytime in iran */
Schedule::command('packages:notify-expiring')
    ->dailyAt('09:00')
    ->timezone('Asia/Tehran')
    ->withoutOverlapping();
