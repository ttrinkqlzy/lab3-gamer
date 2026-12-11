<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'text' => $this->text,
            'created_at' => $this->created_at,
            'product' => $this->product,
            //добавляем признак друга для автора комментария
            'friendsWithAuthor' => $request->user() 
                ? $request->user()->friends()->where('users.id', $this->user_id)->exists() 
                : false,
        ];
    }
}
