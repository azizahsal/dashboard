<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('sync:excel')
    ->everyMinute()
    // Default expiry is 24h — if a run ever gets killed instead of exiting normally, its lock
    // would otherwise block every sync for the rest of the day. A full sync tops out around a
    // couple of minutes, so 10 minutes is generous headroom while still self-healing quickly.
    ->withoutOverlapping(10);
