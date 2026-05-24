<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Task Reminder System Scheduler Definitions
Schedule::command('reminders:send')->everyMinute();
Schedule::command('tasks:mark-overdue')->everyMinute();
Schedule::command('tasks:generate-recurring')->daily();
