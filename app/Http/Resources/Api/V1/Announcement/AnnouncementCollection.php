<?php

namespace App\Http\Resources\Api\V1\Announcement;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class AnnouncementCollection extends ResourceCollection
{
    public $collects = AnnouncementResource::class;

    public function toArray(Request $request): array
    {
        return $this->collection->toArray();
    }
}
