<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

//контроллер rest api для товаров
class ProductApiController extends Controller
{
    //получение списка товаров
    public function index(Request $request)
    {
        //получаем товары вместе с их владельцами с пагинацией
        $products = Product::with('user')->paginate(10);

        //добавляем признак друга к каждому товару
        $products->getCollection()->transform(function ($product) use ($request) {
            $product->is_friend = $this->checkFriend($request->user(), $product->user_id);
            return $product;
        });

        return response()->json($products);
    }

    //получение одного товара
    public function show(Request $request, Product $product)
    {
        $product->load('user');
        $product->is_friend = $this->checkFriend($request->user(), $product->user_id);

        return response()->json($product);
    }

    //создание нового товара
    public function store(Request $request)
    {
        //валидация полей проверь чтобы они совпадали с твоей таблицей products
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]);

        //создаем товар от имени текущего пользователя
        $product = $request->user()->products()->create($validated);

        return response()->json($product, 201);
    }

    //обновление товара
    public function update(Request $request, Product $product)
    {
        //проверка что редактирует владелец или админ
        if ($request->user()->id !== $product->user_id && !$request->user()->is_admin) {
            return response()->json(['error' => 'Доступ запрещен'], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|numeric|min:0',
        ]);

        $product->update($validated);

        return response()->json($product);
    }

    //вспомогательный метод проверки является ли владелец товара другом
    private function checkFriend($user, $ownerId)
    {
        if (!$user || $user->id === $ownerId) {
            return false;
        }

        //проверяем в таблице friends_users есть ли владелец в друзьях у текущего пользователя
        return $user->friends()->where('friend_id', $ownerId)->exists();
    }
}