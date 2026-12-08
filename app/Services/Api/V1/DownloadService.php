<?php

namespace App\Services\Api\V1;

use App\Models\Api\V1\Download;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class DownloadService
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Download::query()
        ->latest()
        ->with('file_type:id,name,extension')
        ->with('file_category:id,name')
        ->paginate($perPage); 
    }

    public function find(Download $download): Download
    {
        return $download;
    }

    public function create(array $data): Download
    {
        return Download::query()->create($data);
    }

    public function update(Download $download, array $data): Download
    {
        $download->update($data);

        return $download->fresh();
    }

    public function delete(Download $download): void
    {
        $download->delete();
    }
}
