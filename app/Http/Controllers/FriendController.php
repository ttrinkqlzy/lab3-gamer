<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FriendController extends Controller
{
    //страница моих подписок и подписчиков
    public function index()
    {
        $me = auth()->user();
        
        //кого я читаю
        $following = $me->friends()->get();
        //кто читает меня (только односторонние подписки)
        $subscribers = $me->subscribers()->wherePivot('status', 'subscribed')->get();
        //непрочитанные уведомления
        $notifications = $me->unreadNotifications;
        
        return view('friends.index', compact('following', 'subscribers', 'notifications'));
    }
    
    //пометить уведомления как прочитанные
    public function markNotificationsRead()
    {
        auth()->user()->unreadNotifications->markAsRead();
        return back()->with('success', 'Уведомления прочитаны');
    }

    //подписка на пользователя
    public function store(User $user)
    {
        $me = auth()->user();
        
        if ($me->id === $user->id) {
            return back()->with('error', 'Нельзя подписаться на самого себя');
        }
        
        $exists = DB::table('friends_users')
            ->where('user_id', $me->id)
            ->where('friend_id', $user->id)
            ->exists();
        
        if ($exists) {
            return back()->with('error', 'Вы уже подписаны на этого пользователя');
        }
        
        //создаем одностороннюю подписку
        DB::table('friends_users')->insert([
            'user_id' => $me->id,
            'friend_id' => $user->id,
            'status' => 'subscribed',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        //вызываем событие обоюдной дружбы
        event(new \App\Events\FriendAdded($me, $user));
        
        return back()->with('success', 'Вы подписались на пользователя');
    }
    
    //отписка от пользователя
    public function destroy(User $user)
    {
        $me = auth()->user();
        
        //удаляем мою подписку
        DB::table('friends_users')
            ->where('user_id', $me->id)
            ->where('friend_id', $user->id)
            ->delete();
        
        //удаляем автоматическую обратную связь
        DB::table('friends_users')
            ->where('user_id', $user->id)
            ->where('friend_id', $me->id)
            ->delete();
        
        return back()->with('success', 'Вы отписались от пользователя');
    }
}