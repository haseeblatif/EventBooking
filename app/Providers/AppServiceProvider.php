<?php
namespace App\Providers;

use App\Models\Booking;
use App\Models\Event;
use App\Policies\BookingPolicy;
use App\Policies\EventPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Gate::policy(Event::class, EventPolicy::class);
        Gate::policy(Booking::class, BookingPolicy::class);
        Schema::defaultStringLength(191);
        Paginator::useBootstrapFive();
    }
}
