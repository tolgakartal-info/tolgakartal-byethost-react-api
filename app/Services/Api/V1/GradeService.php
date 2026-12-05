<?php

namespace App\Services\Api\V1;

use App\Models\Api\V1\Grade;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GradeService
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Grade::query()->latest()->paginate($perPage);
    }

    public function find(Grade $grade): Grade
    {
        return $grade;
    }

    public function create(array $data): Grade
    {
        return Grade::query()->create($data);
    }

    public function update(Grade $grade, array $data): Grade
    {
        $grade->update($data);

        return $grade->fresh();
    }

    public function delete(Grade $grade): void
    {
        $grade->delete();
    }
}
