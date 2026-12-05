<?php

namespace App\Http\Resources\Api\V1\LessonStatus;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LessonStatusResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
