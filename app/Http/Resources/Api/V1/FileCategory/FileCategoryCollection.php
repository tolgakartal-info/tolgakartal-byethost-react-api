<?php

namespace App\Http\Resources\Api\V1\FileCategory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class FileCategoryCollection extends ResourceCollection
{
    public $collects = FileCategoryResource::class;

    public function toArray(Request $request): array
    {
        return $this->collection->toArray();
    }
}
