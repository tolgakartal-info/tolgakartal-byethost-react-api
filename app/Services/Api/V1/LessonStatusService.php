<?php

namespace App\Services\Api\V1;

use App\Models\Api\V1\LessonStatus;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class LessonStatusService
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return LessonStatus::query()->latest()->paginate($perPage);
    }

    public function find(LessonStatus $lessonStatus): LessonStatus
    {
        return $lessonStatus;
    }

    public function create(array $data): LessonStatus
    {
        return LessonStatus::query()->create($data);
    }

    public function update(LessonStatus $lessonStatus, array $data): LessonStatus
    {
        $lessonStatus->update($data);

        return $lessonStatus->fresh();
    }

    public function delete(LessonStatus $lessonStatus): void
    {
        $lessonStatus->delete();
    }
}
