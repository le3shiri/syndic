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
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \App\Models\Syndic::observe(\App\Observers\AuditLogObserver::class);
        \App\Models\User::observe(\App\Observers\AuditLogObserver::class);
        \App\Models\Plan::observe(\App\Observers\AuditLogObserver::class);
        \App\Models\Subscription::observe(\App\Observers\AuditLogObserver::class);
        \App\Models\Invoice::observe(\App\Observers\AuditLogObserver::class);
        \App\Models\Payment::observe(\App\Observers\AuditLogObserver::class);
        \App\Models\Residence::observe(\App\Observers\AuditLogObserver::class);
        \App\Models\Ticket::observe(\App\Observers\AuditLogObserver::class);
        \App\Models\Expense::observe(\App\Observers\AuditLogObserver::class);
    }
}
