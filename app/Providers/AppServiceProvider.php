<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use App\Models\Appointment;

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
        View::composer('layouts.admin', function ($view) {
            $unreadAppointments = Appointment::where('is_read', false)->count();
            $lowStockProducts = \App\Models\Product::where('stock', '<', 5)->get();
            
            $view->with('stats', [
                'unread_appointments' => $unreadAppointments,
                'unread_list' => Appointment::with(['service', 'professional'])
                                    ->where('is_read', false)
                                    ->latest()
                                    ->take(5)
                                    ->get(),
                'low_stock_products' => $lowStockProducts,
                'low_stock_count' => $lowStockProducts->count(),
                'total_notifications' => $unreadAppointments + $lowStockProducts->count()
            ]);
        });
    }
}
