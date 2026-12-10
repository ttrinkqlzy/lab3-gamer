<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\Product;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        //включаем русскую локализацию для дат
        \Carbon\Carbon::setLocale('ru');
        //включаем Bootstrap 5 для пагинации
        Paginator::useBootstrapFive();
        //редактировать может только автор или админ
        Gate::define('update-product', function (User $user, Product $product) {
            return $user->id === $product->user_id || $user->is_admin;
        });

        //мягко удалять может только автор или админ
        Gate::define('delete-product', function (User $user, Product $product) {
            return $user->id === $product->user_id || $user->is_admin;
        });

        //восстанавливать и удалять навсегда может только админ
        Gate::define('restore-product', function (User $user) {
            return $user->is_admin;
        });

        Gate::define('force-delete-product', function (User $user) {
            return $user->is_admin;
        });
    }
}