<?php

namespace App\Http\Resources\Api\V1\LessonStatus;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class LessonStatusCollection extends ResourceCollection
{
    public $collects = LessonStatusResource::class;

    public function toArray(Request $request): array
    {
        return $this->collection->toArray();
    }
}
