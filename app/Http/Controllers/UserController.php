<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    //список всех продавцов
    public function index()
    {
        //подгружаем количество товаров и первые 3 товара для превью
        $users = User::withCount('products')
            ->with(['products' => function ($query) {
                $query->latest()->take(3);
            }])
            ->orderBy('id', 'asc')
            ->get();

        return view('users.index', compact('users'));
    }
}