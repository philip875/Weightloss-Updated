<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Chat notification scheduler
Schedule::command('chat:schedule-notifications')->everyFiveMinutes();

// Health review notification scheduler - runs daily at 9:00 AM
Schedule::command('health:send-review-notifications')->dailyAt('09:00');