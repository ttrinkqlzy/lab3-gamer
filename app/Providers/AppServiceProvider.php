<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\Product;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        //1) создавать может любой авторизованный
        
        //2) редактировать может только автор или админ
        Gate::define('update-product', function (User $user, Product $product) {
            return $user->id === $product->user_id || $user->is_admin;
        });

        //3) мягко удалять может только автор или админ
        Gate::define('delete-product', function (User $user, Product $product) {
            return $user->id === $product->user_id || $user->is_admin;
        });

        //4) восстанавливать и удалять навсегда может только админ
        Gate::define('restore-product', function (User $user) {
            return $user->is_admin;
        });

        Gate::define('force-delete-product', function (User $user) {
            return $user->is_admin;
        });
    }
}