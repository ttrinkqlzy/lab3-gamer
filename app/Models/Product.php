<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Поля, которые разрешено массово заполнять
     */
    protected $fillable = [
        'user_id',
        'type',
        'title',
        'short_desc',
        'full_desc',
        'hint_word',
        'hint_text',
        'image',
        'released_at',
    ];

    /**
     * released_at автоматически станет объектом Carbon
     * мутатор для даты в Laravel
     */
    protected $casts = [
        'released_at' => 'date',
    ];

    /**
     * мутатор для чтения форматирует дату в читаемый вид
     * $product->released_at_formatted
     */
    public function getReleasedAtFormattedAttribute(): string
    {
        return $this->released_at
            ? Carbon::parse($this->released_at)->format('d.m.Y')
            : '-';
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    //связь с комментариями к товару
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
    /**
     *проверка прав на уровне модели Events/Closures
     */
    protected static function booted(): void
    {
        //проверка при обновлении (update)
        static::updating(function (Product $product) {
            if (auth()->check() && auth()->id() !== $product->user_id && !auth()->user()->is_admin) {
                throw new \Exception('Доступ запрещён: вы не можете редактировать чужой товар.');
            }
        });

        //проверка при удалении (soft delete/force delete)
        static::deleting(function (Product $product) {
            //если пользователь авторизован и это не его товар и он не админ
            if (auth()->check() && auth()->id() !== $product->user_id && !auth()->user()->is_admin) {
                throw new \Exception('Доступ запрещён: вы не можете удалять чужой товар.');
            }
        });
    }
}