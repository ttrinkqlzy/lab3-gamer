<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Product;
use App\Models\Comment;
use App\Http\Resources\CommentResource;
use App\Http\Resources\ProductResource; //импорт ресурса товаров

//маршруты api защищенные токеном passport
Route::middleware('auth:api')->group(function () {

    //маршруты для основной сущности товары
    Route::get('products', function() {
        //выводим список товаров через ресурс
        return ProductResource::collection(Product::all());
    });

    Route::get('products/{id}', function($id) {
        //выводим один товар через ресурс
        return new ProductResource(Product::findOrFail($id));
    });

    Route::post('products', function(Request $request) {
        //берем все данные из запроса
        $data = $request->all();
        //принудительно назначаем владельцем текущего пользователя
        $data['user_id'] = $request->user()->id;
        //создаем товар
        return Product::create($data);
    });
    Route::put('products/{id}', function(Request $request, $id) {
        $product = Product::findOrFail($id);
        $product->update($request->all());
        return $product;
    });

    //маршруты для вторичной сущности комментарии
    Route::get('comments', function() {
        return CommentResource::collection(Comment::all());
    });

    Route::get('comments/{id}', function($id) {
        return new CommentResource(Comment::find($id));
    });

    Route::post('comments', function(Request $request) {
        //берем все данные
        $data = $request->all();
        //принудительно назначаем автора комментария
        $data['user_id'] = $request->user()->id;
        
        return Comment::create($data);
    });

    Route::put('comments/{id}', function(Request $request, $id) {
        $comment = Comment::findOrFail($id);
        $comment->update($request->all());
        return $comment;
    });

});