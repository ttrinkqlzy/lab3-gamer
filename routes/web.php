<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApiTokenController;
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
    //корзина конкретного пользователя
    Route::get('/users/{username}/trashed', [ProductController::class, 'trashedByUser'])->name('products.trashed-by-user');
    //список всех продавцов
    Route::get('/users', [\App\Http\Controllers\UserController::class, 'index'])->name('users.index');
    //только для авторизованных пользователей
    Route::middleware('auth')->group(function () {
    //лента друзей
    Route::get('/feed', [ProductController::class, 'feed'])->name('products.feed');
    //страница моих партнеров
    Route::get('/friends', [\App\Http\Controllers\FriendController::class, 'index'])->name('friends.index');
    Route::post('/friends/notifications/read', [\App\Http\Controllers\FriendController::class, 'markNotificationsRead'])->name('friends.notifications.read');
    //маршруты для подписок
    Route::post('/users/{user}/subscribe', [\App\Http\Controllers\FriendController::class, 'store'])->name('friends.store');
    Route::delete('/users/{user}/unsubscribe', [\App\Http\Controllers\FriendController::class, 'destroy'])->name('friends.destroy');
    //ресурсные маршруты show, edit, update, destroy видят и удаленные товары
    Route::resource('products', ProductController::class)->except(['index'])->withTrashed();
    //восстановление и полное удаление (только для админа)
    Route::post('/products/{product}/restore', [ProductController::class, 'restore'])->name('products.restore')->withTrashed();
    Route::delete('/products/{product}/force-delete', [ProductController::class, 'forceDelete'])->name('products.force-delete')->withTrashed();
    //маршруты профиля от Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    //маршрут выдачи персонального api токена
    Route::post('/profile/api-token', [ApiTokenController::class, 'store'])->name('profile.api-token');
    Route::get('/admin/trashed', [ProductController::class, 'trashed'])->name('products.trashed');
    Route::post('/admin/trashed/restore-all', [ProductController::class, 'restoreAll'])->name('products.restore-all');
    Route::delete('/admin/trashed/force-delete-all', [ProductController::class, 'forceDeleteAll'])->name('products.force-delete-all');
    //маршруты для комментариев с поддержкой удаленных записей
    Route::post('/products/{product}/comments', [\App\Http\Controllers\CommentController::class, 'store'])->name('comments.store')->withTrashed();
    Route::delete('/comments/{comment}', [\App\Http\Controllers\CommentController::class, 'destroy'])->name('comments.destroy')->withTrashed();
    Route::post('/comments/{comment}/restore', [\App\Http\Controllers\CommentController::class, 'restore'])->name('comments.restore')->withTrashed();
    //дашборд Breeze
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware(['auth', 'verified'])->name('dashboard');
});

require __DIR__.'/auth.php';