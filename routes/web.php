<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

//главная страница если залогинен редирект на его товары, иначе на логин
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('products.index', auth()->id());
    }
    return redirect()->route('login');
});

//список товаров конкретного пользователя по ID
Route::get('/users/{user}/products', [ProductController::class, 'index'])->name('products.index');

//только для авторизованных пользователей
Route::middleware('auth')->group(function () {
    //создание, редактирование и удаление товаров
    Route::resource('products', ProductController::class)->except(['index']);
    
    //маршруты профиля от Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    //дашборд Breeze
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware(['auth', 'verified'])->name('dashboard');
});

require __DIR__.'/auth.php';