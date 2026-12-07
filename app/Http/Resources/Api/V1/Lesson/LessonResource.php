<?php

namespace App\Http\Resources\Api\V1\Lesson;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LessonResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'week' =>$this->week,
            'title' => $this->title,
            'content' => $this->content,
            'term' =>$this->whenLoaded('term'),
            'grade' =>$this->whenLoaded('grade'),
            'lesson_status' =>$this->whenLoaded('lesson_status'),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
