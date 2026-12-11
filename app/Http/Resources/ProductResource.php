<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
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
            'type' => $this->type,
            'title' => $this->title,
            'short_desc' => $this->short_desc,
            'full_desc' => $this->full_desc,
            'image' => $this->image,
            'user_id' => $this->user_id,
            //добавляем признак друга через таблицу friends_users
            'friendsWithAuthor' => $request->user() 
                ? $request->user()->friends()->where('users.id', $this->user_id)->exists() 
                : false,
        ];
    }
}
