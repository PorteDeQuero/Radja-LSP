<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        View::composer('layouts.admin', function ($view): void {
            $view->with('adminNavCounts', [
                'accounts' => User::where('role', 'penyewa')->where('account_status', 'pending')->count(),
                'bookings' => Booking::where('status', 'pending')->count(),
                'payments' => Payment::where('status', 'pending')->count(),
            ]);
        });
    }
}
