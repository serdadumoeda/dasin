<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate; // <-- Import Gate
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Tambahkan ini: Gate secara implisit akan memberikan akses ke Superadmin
        // Metode ini akan dijalankan sebelum semua pengecekan otorisasi lainnya.
        Gate::before(function ($user, $ability) {
            return $user->hasRole('Superadmin') ? true : null;
        });
    }
}