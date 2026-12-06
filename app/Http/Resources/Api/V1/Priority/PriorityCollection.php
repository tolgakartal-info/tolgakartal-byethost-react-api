<?php

namespace App\Http\Resources\Api\V1\Priority;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class PriorityCollection extends ResourceCollection
{
    public $collects = PriorityResource::class;

    public function toArray(Request $request): array
    {
        return $this->collection->toArray();
    }
}
