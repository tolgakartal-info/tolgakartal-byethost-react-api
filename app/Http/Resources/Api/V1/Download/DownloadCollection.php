<?php

namespace App\Http\Resources\Api\V1\Download;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class DownloadCollection extends ResourceCollection
{
    public $collects = DownloadResource::class;

    public function toArray(Request $request): array
    {
        return $this->collection->toArray();
    }
}
