<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Laravel\Passport\Passport;
use Illuminate\Support\Facades\Log;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        // ...
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        // DAFTARKAN SCOPE ADMIN
        ##Passport::tokensCan([
          ##  'admin' => 'Full access to admin API endpoints (M2M)'##,
        ##]);

        // Logging sementara untuk memastikan method boot dipanggil
        Log::info('AuthServiceProvider boot executed - tokensCan registered');
    }
}