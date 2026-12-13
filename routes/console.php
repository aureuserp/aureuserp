<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Schedule::command('restaurant-pos:dispatch-scheduled-order-reminders')
    ->everyMinute()
    ->withoutOverlapping(10)
    ->onOneServer();

Schedule::command('edge:recover-inbox')
    ->everyMinute()
    ->withoutOverlapping(10)
    ->onOneServer();

Schedule::command('edge:check-maintenance')
    ->everyFiveMinutes()
    ->withoutOverlapping(15)
    ->onOneServer();

Schedule::command('chatter:maintain --escalate --apply')
    ->hourly()
    ->withoutOverlapping(60)
    ->onOneServer();

if (config('edge.archive_key_path') && config('edge.archive_path')) {
    Schedule::command('cashier:archive')->dailyAt('03:10')->withoutOverlapping(1440)->onOneServer();
}
