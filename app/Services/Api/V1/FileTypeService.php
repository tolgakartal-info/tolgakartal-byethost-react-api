<?php

namespace App\Services\Api\V1;

use App\Models\Api\V1\FileType;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class FileTypeService
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return FileType::query()->latest()->paginate($perPage);
    }

    public function find(FileType $fileType): FileType
    {
        return $fileType;
    }

    public function create(array $data): FileType
    {
        return FileType::query()->create($data);
    }

    public function update(FileType $fileType, array $data): FileType
    {
        $fileType->update($data);

        return $fileType->fresh();
    }

    public function delete(FileType $fileType): void
    {
        $fileType->delete();
    }
}
