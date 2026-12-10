<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    //список всех продавцов
    public function index()
    {
        //подгружаем количество товаров, первых 3 товара, количество подписчиков и партнёров
        $users = User::withCount([
                'products',
                //считаем только односторонних подписчиков
                'subscribers' => function ($query) {
                    $query->where('friends_users.status', 'subscribed');
                },
                //считаем только партнеров
                'friends as partners_count' => function ($query) {
                    $query->where('friends_users.status', 'partner');
                }
            ])
            ->with(['products' => function ($query) {
                $query->latest()->take(3);
            }])
            ->orderBy('id', 'asc')
            ->get();

        //получаем подписки текущего пользователя в виде массива friend_id => status
        $subscriptions = [];
        if (auth()->check()) {
            $subscriptions = DB::table('friends_users')
                ->where('user_id', auth()->id())
                ->pluck('status', 'friend_id')
                ->toArray();
        }

        return view('users.index', compact('users', 'subscriptions'));
    }
}