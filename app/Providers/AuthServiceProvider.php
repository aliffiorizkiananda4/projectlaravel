<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        \App\Models\Application::class => \App\Policies\ApplicationPolicy::class,
    ];

    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Define Gates for role-based access
        Gate::define('is-admin', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('is-officer', function (User $user) {
            return in_array($user->role, ['admin', 'officer']);
        });

        Gate::define('is-customer', function (User $user) {
            return $user->role === 'customer';
        });

        Gate::define('is-authenticated', function (User $user) {
            return true; // All authenticated users
        });
    }
}
