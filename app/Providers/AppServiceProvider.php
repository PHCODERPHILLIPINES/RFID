<?php

namespace App\Providers;

use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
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
        // Define Profile Gates
        Gate::define('view-profile', function(User $user) {
            return in_array($user->role, [RoleEnum::SUPER_ADMIN, RoleEnum::ADMIN, RoleEnum::VIEWER]);
        });
        Gate::define('create-profile', function(User $user) {
            return in_array($user->role, [RoleEnum::SUPER_ADMIN, RoleEnum::ADMIN]);
        });
        Gate::define('update-profile', function(User $user) {
            return in_array($user->role, [RoleEnum::SUPER_ADMIN, RoleEnum::ADMIN]);
        });
        Gate::define('delete-profile', function(User $user) {
            return in_array($user->role, [RoleEnum::SUPER_ADMIN, RoleEnum::ADMIN]);
        });

        // Catalog Gates
        Gate::define('manage-grades', function(User $user) {
            return in_array($user->role, [RoleEnum::SUPER_ADMIN, RoleEnum::ADMIN]);
        });
        Gate::define('manage-sections', function(User $user) {
            return in_array($user->role, [RoleEnum::SUPER_ADMIN, RoleEnum::ADMIN]);
        });
        Gate::define('manage-units', function(User $user) {
            return in_array($user->role, [RoleEnum::SUPER_ADMIN, RoleEnum::ADMIN]);
        });
        Gate::define('manage-school-years', function(User $user) {
            return in_array($user->role, [RoleEnum::SUPER_ADMIN, RoleEnum::ADMIN]);
        });
        Gate::define('destroy-school-years', function(User $user) {
            return in_array($user->role, [RoleEnum::SUPER_ADMIN]);
        });
        Gate::define('set-current-school-year', function(User $user) {
            return in_array($user->role, [RoleEnum::SUPER_ADMIN]);
        });
        Gate::define('manage-grade-sections', function(User $user) {
            return in_array($user->role, [RoleEnum::SUPER_ADMIN, RoleEnum::ADMIN]);
        });
        Gate::define('manage-rfid-cards', function(User $user) {
            return in_array($user->role, [RoleEnum::SUPER_ADMIN, RoleEnum::ADMIN]);
        });
    }
}
