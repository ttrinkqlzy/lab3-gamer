<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewSubscriberNotification extends Notification
{
    use Queueable;

    protected $subscriber;

    //передаем того кто подписался
    public function __construct(User $subscriber)
    {
        $this->subscriber = $subscriber;
    }

    //сохраняем в базу данных
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    //данные для хранения
    public function toArray(object $notifiable): array
    {
        return [
            'subscriber_id' => $this->subscriber->id,
            'subscriber_name' => $this->subscriber->name,
            'message' => $this->subscriber->name . ' подписался на вас',
        ];
    }
}