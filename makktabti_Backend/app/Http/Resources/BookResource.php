<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $lang = $request->header('Accept-Language', 'ar');
        $user = $request->user('sanctum');

        return [
            'id' => $this->id,
            'category_id' => $this->category_id,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'title' => $lang === 'en' ? $this->title_en : $this->title_ar,
            'title_ar' => $this->title_ar,
            'title_en' => $this->title_en,
            'author' => $lang === 'en' ? $this->author_en : $this->author_ar,
            'author_ar' => $this->author_ar,
            'author_en' => $this->author_en,
            'description' => $lang === 'en' ? $this->description_en : $this->description_ar,
            'description_ar' => $this->description_ar,
            'description_en' => $this->description_en,
            'available_quantity' => $this->available_quantity,
            'price' => (float) $this->price,
            'cover_image' => $this->cover_image ? asset('storage/' . $this->cover_image) : null,
            'is_favorite' => $user ? $user->favorites()->where('book_id', $this->id)->exists() : false,
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}