<?php

namespace App\Providers;
use App\Models\Shipments;
use Illuminate\Support\ServiceProvider;
use App\Observers\ShipmentObserver;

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
    public function boot(): void
    {
        Shipments::observe(ShipmentObserver::class);
    }
}
