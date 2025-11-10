<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('tasks:send-reminders')->everyMinute();
Schedule::command('tasks:generate-recurring')->everyMinute();
Schedule::command('analyze:habits')->everyMinute();
Schedule::command('reminders:send')->everyMinute();
Schedule::command('promotions:expire')->everyMinute();
