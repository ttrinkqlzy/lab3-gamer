<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'product_id',
        'user_id',
        'text',
    ];

    //связь с товаром
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    //связь с пользователем который оставил отзыв
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}