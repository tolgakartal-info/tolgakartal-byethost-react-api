<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Api\V1\Lesson;
use App\Http\Requests\Api\V1\Lesson\DestroyLessonRequest;
use App\Http\Requests\Api\V1\Lesson\IndexLessonRequest;
use App\Http\Requests\Api\V1\Lesson\ShowLessonRequest;
use App\Http\Requests\Api\V1\Lesson\StoreLessonRequest;
use App\Http\Requests\Api\V1\Lesson\UpdateLessonRequest;
use App\Http\Resources\Api\V1\Lesson\LessonCollection;
use App\Http\Resources\Api\V1\Lesson\LessonResource;
use App\Services\Api\V1\LessonService;
use Illuminate\Http\JsonResponse;

class LessonController extends Controller
{
    public function __construct(protected LessonService $lessonService)
    {
    }

    /**
     *  Get List Lessons Pagination
     */
    public function index(IndexLessonRequest $request): LessonCollection
    {
        $perPage = max(1, min(100, (int) $request->integer('per_page', 10)));
        $items = $this->lessonService->paginate($perPage,$request->grade_id);

        return new LessonCollection($items);
    }

    /**
     *  Add New Announcement
     */
    public function store(StoreLessonRequest $request): JsonResponse
    {
        $lesson = $this->lessonService->create($request->validated());

        return (new LessonResource($lesson))
            ->response()
            ->setStatusCode(201);
    }

    /**
     *  Get Lesson By Id
     */
    public function show(ShowLessonRequest $request, Lesson $lesson): LessonResource
    {
        return new LessonResource($this->lessonService->find($lesson));
    }

    /**
     *  Update Lesson
     */
    public function update(UpdateLessonRequest $request, Lesson $lesson): LessonResource
    {
        $updated = $this->lessonService->update($lesson, $request->validated());

        return new LessonResource($updated);
    }

    /**
     *  Delete Lesson
     */
    public function destroy(DestroyLessonRequest $request, Lesson $lesson): JsonResponse
    {
        $this->lessonService->delete($lesson);

        return response()->json([
            'message' => 'Deleted successfully.',
        ]);
    }
}
