<?php

namespace App\Services\Api\V1;

use App\Models\Api\V1\FileCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class FileCategoryService
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return FileCategory::query()->latest()->paginate($perPage);
    }

    public function find(FileCategory $fileCategory): FileCategory
    {
        return $fileCategory;
    }

    public function create(array $data): FileCategory
    {
        return FileCategory::query()->create($data);
    }

    public function update(FileCategory $fileCategory, array $data): FileCategory
    {
        $fileCategory->update($data);

        return $fileCategory->fresh();
    }

    public function delete(FileCategory $fileCategory): void
    {
        $fileCategory->delete();
    }
}
