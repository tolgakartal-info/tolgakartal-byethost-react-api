<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Models\Api\V2\Lesson;
use App\Http\Requests\Api\V2\Lesson\DestroyLessonRequest;
use App\Http\Requests\Api\V2\Lesson\IndexLessonRequest;
use App\Http\Requests\Api\V2\Lesson\ShowLessonRequest;
use App\Http\Requests\Api\V2\Lesson\StoreLessonRequest;
use App\Http\Requests\Api\V2\Lesson\UpdateLessonRequest;
use App\Http\Resources\Api\V2\Lesson\LessonCollection;
use App\Http\Resources\Api\V2\Lesson\LessonResource;
use App\Services\Api\V2\LessonService;
use Illuminate\Http\JsonResponse;

class LessonController extends Controller
{
    public function __construct(protected LessonService $lessonService)
    {
    }

    public function index(IndexLessonRequest $request): LessonCollection
    {
        $perPage = max(1, min(100, (int) $request->integer('per_page', 15)));
        $items = $this->lessonService->paginate($perPage);

        return new LessonCollection($items);
    }

    public function store(StoreLessonRequest $request): JsonResponse
    {
        $lesson = $this->lessonService->create($request->validated());

        return (new LessonResource($lesson))
            ->response()
            ->setStatusCode(201);
    }

    public function show(ShowLessonRequest $request, Lesson $lesson): LessonResource
    {
        return new LessonResource($this->lessonService->find($lesson));
    }

    public function update(UpdateLessonRequest $request, Lesson $lesson): LessonResource
    {
        $updated = $this->lessonService->update($lesson, $request->validated());

        return new LessonResource($updated);
    }

    public function destroy(DestroyLessonRequest $request, Lesson $lesson): JsonResponse
    {
        $this->lessonService->delete($lesson);

        return response()->json([
            'message' => 'Deleted successfully.',
        ]);
    }
}
