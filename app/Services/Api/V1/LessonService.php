<?php

namespace App\Services\Api\V1;

use App\Models\Api\V1\Lesson;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LessonService
{
    public function paginate(int $perPage = 10,$gradeId = 0 ): LengthAwarePaginator
    {
        return Lesson::query()
        ->with('grade:id,name')
        ->when($gradeId, function ($query, int $gradeId) {
            $query->where('grade_id', $gradeId);
        })
        ->with('lesson_status:id,name') 
        ->latest()
        ->orderBy('week')
        ->paginate($perPage);
    }

    public function find(Lesson $lesson): Lesson
    {
        $lesson->load([
            'grade:id,name',
            'lesson_status:id,name',
        ]);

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
