<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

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
        /**
         * Perbaikan: Tambahkan tanda $ pada variabel user.
         * Gate ini memastikan fitur admin hanya bisa diakses role admin[cite: 7, 12].
         */
        Gate::define('admin-only', function (User $user) {
            return $user->role === 'admin';
        });

        /**
         * Gate untuk memastikan proteksi akses.
         * User hanya bisa membatalkan/melihat data miliknya sendiri[cite: 71].
         */
        Gate::define('update-queue', function (User $user, $queue) {
            return $user->id === $queue->user_id;
        });
    }
}