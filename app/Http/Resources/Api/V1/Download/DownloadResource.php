<?php

namespace App\Http\Resources\Api\V1\Download;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DownloadResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'file_type' =>$this->whenLoaded('file_type'), 
            'file_category' =>$this->whenLoaded('file_category'),
            'title' => $this->title,
            'content' => $this->content,
            'url' => $this->url,
            'size' => $this->size,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(), 
        ];
    }
}
