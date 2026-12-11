<?php

namespace App\Models;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
//traits и контракты для работы с токенами passport
use Laravel\Passport\Contracts\OAuthenticatable;
use Laravel\Passport\HasApiTokens;
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property bool $is_admin
 * @property string|null $username
 */
class User extends Authenticatable implements OAuthenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'username',
        'is_admin',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    //связь с отзывами пользователя
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    //связь с теми на кого я подписан
    public function friends()
    {
        return $this->belongsToMany(User::class, 'friends_users', 'user_id', 'friend_id')
            ->withPivot('status')
            ->withTimestamps();
    }

    //связь с теми кто подписан на меня
    public function subscribers()
    {
        return $this->belongsToMany(User::class, 'friends_users', 'friend_id', 'user_id')
            ->withPivot('status')
            ->withTimestamps();
    }

    protected static function booted(): void
    {
        static::saving(function (User $user) {
            if ($user->is_admin && $user->isDirty('is_admin')) {
                static::where('id', '!=', $user->id ?? 0)
                    ->where('is_admin', true)
                    ->update(['is_admin' => false]);
            }
        });
    }
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
