<?php

namespace App\Providers;

use App\Models\User; // Import the User model
use Illuminate\Support\Facades\Gate; // Import the Gate facade
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy', // Example, keep this if you have policies
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Define a Gate for accessing the admin panel (used for general admin access)
        Gate::define('access-admin-panel', function (User $user) {
            return $user->is_admin;
        });

        // Define a Gate for updating user roles (used for the "Make Admin" button)
        Gate::define('update-user-role', function (User $loggedInUser, User $targetUser) {
            // Only allow users with the 'is_admin' flag to update roles
            if (!$loggedInUser->is_admin) {
                return false;
            }

            // Prevent an admin from trying to update their own role from this list
            // (You can remove this line if you want an admin to be able to de-admin themselves from this list,
            // but it's generally safer to require a separate profile edit page for that).
            return $loggedInUser->id !== $targetUser->id;
        });
    }
}