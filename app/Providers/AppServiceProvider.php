<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport; // Tambahkan ini

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Pindahkan ke sini
        Passport::tokensCan([
            'admin' => 'Full access to admin API endpoints (M2M)',
        ]);
    }
}