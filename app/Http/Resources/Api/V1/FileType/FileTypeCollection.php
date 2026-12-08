<?php

namespace App\Http\Resources\Api\V1\FileType;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class FileTypeCollection extends ResourceCollection
{
    public $collects = FileTypeResource::class;

    public function toArray(Request $request): array
    {
        return $this->collection->toArray();
    }
}
