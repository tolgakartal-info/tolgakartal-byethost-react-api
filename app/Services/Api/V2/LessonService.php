<?php

namespace App\Services\Api\V2;

use App\Models\Api\V2\Lesson;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class LessonService
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Lesson::query()->latest()->paginate($perPage);
    }

    public function find(Lesson $lesson): Lesson
    {
        return $lesson;
    }

    public function create(array $data): Lesson
    {
        return Lesson::query()->create($data);
    }

    public function update(Lesson $lesson, array $data): Lesson
    {
        $lesson->update($data);

        return $lesson->fresh();
    }

    public function delete(Lesson $lesson): void
    {
        $lesson->delete();
    }
}
