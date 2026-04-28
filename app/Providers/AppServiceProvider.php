<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
use App\Models\Order;
use App\Observers\OrderObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */

    public function boot()
    {
        Relation::morphMap([
            'doctor' => \App\Models\Doctor::class,
            'user' => \App\Models\User::class,
        ]);
         Order::observe(OrderObserver::class);
    }
    }
