<?php

namespace App\Listeners;

use App\Events\FriendAdded;
use App\Notifications\NewSubscriberNotification;
use Illuminate\Support\Facades\DB;

class CreateMutualFriendship
{
    public function handle(FriendAdded $event): void
    {
        $user = $event->user;
        $friend = $event->friend;

        //проверяем есть ли уже обратная связь
        $mutual = DB::table('friends_users')
            ->where('user_id', $friend->id)
            ->where('friend_id', $user->id)
            ->exists();

        if ($mutual) {
            //если есть обновляем обе записи на партнеров
            DB::table('friends_users')
                ->where('user_id', $user->id)
                ->where('friend_id', $friend->id)
                ->update(['status' => 'partner', 'updated_at' => now()]);

            DB::table('friends_users')
                ->where('user_id', $friend->id)
                ->where('friend_id', $user->id)
                ->update(['status' => 'partner', 'updated_at' => now()]);
        } else {
            //если нет, создаем сразу обоюдную дружбу
            DB::table('friends_users')->insert([
                [
                    'user_id' => $user->id,
                    'friend_id' => $friend->id,
                    'status' => 'partner', //сразу партнер
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'user_id' => $friend->id,
                    'friend_id' => $user->id,
                    'status' => 'partner', //сразу партнер
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ]);
        }

        //отправляем уведомление
        $friend->notify(new NewSubscriberNotification($user));
    }
}