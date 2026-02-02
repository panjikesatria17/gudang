<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        \App\Events\OrderTransitioned::class => [
            \App\Listeners\CreateInvoiceFromOrder::class,
        ],
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        parent::boot();
    }
}
