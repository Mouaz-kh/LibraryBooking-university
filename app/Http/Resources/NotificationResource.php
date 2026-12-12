<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $lang = $request->header('Accept-Language', 'ar');

        return [
            'id' => $this->id,
            'title' => $lang === 'en' ? $this->title_en : $this->title_ar,
            'body' => $lang === 'en' ? $this->body_en : $this->body_ar,
            'type' => $this->type,
            'data' => $this->data,
            'is_read' => !is_null($this->read_at),
            'read_at' => $this->read_at?->toDateTimeString(),
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}