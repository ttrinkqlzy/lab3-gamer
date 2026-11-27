<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

//главная страница если залогинен редирект на его товары, иначе на логин
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('products.index', auth()->user()->username);
    }
    return redirect()->route('login');
});

    //список товаров конкретного пользователя по ID
    Route::get('/users/{username}/products', [ProductController::class, 'index'])->name('products.index');
    //список всех продавцов
    Route::get('/users', [\App\Http\Controllers\UserController::class, 'index'])->name('users.index');
    //только для авторизованных пользователей
    Route::middleware('auth')->group(function () {
    //ресурсные маршруты show, edit, update, destroy видят и удаленные товары
    Route::resource('products', ProductController::class)->except(['index'])->withTrashed();
    //восстановление и полное удаление (только для админа)
    Route::post('/products/{product}/restore', [ProductController::class, 'restore'])->name('products.restore')->withTrashed();
    Route::delete('/products/{product}/force-delete', [ProductController::class, 'forceDelete'])->name('products.force-delete')->withTrashed();
    //маршруты профиля от Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/admin/trashed', [ProductController::class, 'trashed'])->name('products.trashed');
    Route::post('/admin/trashed/restore-all', [ProductController::class, 'restoreAll'])->name('products.restore-all');
    Route::delete('/admin/trashed/force-delete-all', [ProductController::class, 'forceDeleteAll'])->name('products.force-delete-all');
    //дашборд Breeze
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware(['auth', 'verified'])->name('dashboard');
});

require __DIR__.'/auth.php';