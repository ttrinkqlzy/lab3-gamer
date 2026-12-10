<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FriendAdded
{
    use Dispatchable, SerializesModels;

    public $user;
    public $friend;

    public function __construct(User $user, User $friend)
    {
        $this->user = $user; //кто подписался
        $this->friend = $friend; //на кого подписались
    }
}