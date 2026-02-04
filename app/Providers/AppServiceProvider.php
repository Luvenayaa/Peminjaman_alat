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
        // Force load helper to avoid autoloading issues
        if (file_exists(app_path('Helpers/ActivityLogHelper.php'))) {
            require_once app_path('Helpers/ActivityLogHelper.php');
        }

        // Register Policies
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Return_::class, \App\Policies\ReturnPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Loan::class, \App\Policies\LoanPolicy::class);
    }
}
