<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind the printer service implementation depending on environment
        $this->app->bind(\App\Services\Printer\PrinterServiceInterface::class, function ($app) {
            if ($app->environment('testing')) {
                return new \App\Services\Printer\FakePrinterService();
            }

            // Prefer the ESC/POS implementation if the library exists; otherwise fallback to Fake
            if (class_exists(\Mike42\Escpos\Printer::class)) {
                return new \App\Services\Printer\EscposPrinterService();
            }

            return new \App\Services\Printer\FakePrinterService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // register policies
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Invoice::class, \App\Policies\InvoicePolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Order::class, \App\Policies\OrderPolicy::class);
    }
}
