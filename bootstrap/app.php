<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Console\Scheduling\Schedule;
use App\Http\Middleware\RedirectIfAuthenticated;
use App\Http\Middleware\Authenticate;
use App\Http\Middleware\RedirectMiddleware;
use App\Http\Middleware\Log404Suggestions;
use App\Http\Middleware\EnsureCheckoutEmailVerified;
use App\Http\Middleware\TrackDoctorActivity;
use App\Console\Commands\SendReminderEmails;
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withCommands([
        SendReminderEmails::class,
    ])
    ->withSchedule(function (Schedule $schedule) {
         $schedule->command('reminders:send')
                 ->everyFiveMinutes()
                 ->withoutOverlapping()
                 ->runInBackground();
    })
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'guest' => RedirectIfAuthenticated::class,
            'auth' => Authenticate::class,
            'redirects' => RedirectMiddleware::class,
            'log404' => Log404Suggestions::class,
            'checkout.verified' => EnsureCheckoutEmailVerified::class,
        ]);

        $middleware->web(append: [
            RedirectMiddleware::class,
            Log404Suggestions::class,
            TrackDoctorActivity::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
