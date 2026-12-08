<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\Passenger;
use App\Policies\BookingPolicy;
use App\Policies\PassengerDocumentPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->usePublicPath(base_path('../public_html'));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Daftarkan policy akses booking dan dokumen identitas penumpang (P1-2).
        Gate::policy(Booking::class, BookingPolicy::class);
        Gate::policy(Passenger::class, PassengerDocumentPolicy::class);
    }
}
