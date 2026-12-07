<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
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
        // La app usa Bootstrap 5, así que la paginación también
        Paginator::useBootstrapFive();

        // Mensajes de validación y fechas en español
        app()->setLocale('es');
        Carbon::setLocale('es');
    }
}
