<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Api\V1\LessonStatus;
use App\Http\Requests\Api\V1\LessonStatus\DestroyLessonStatusRequest;
use App\Http\Requests\Api\V1\LessonStatus\IndexLessonStatusRequest;
use App\Http\Requests\Api\V1\LessonStatus\ShowLessonStatusRequest;
use App\Http\Requests\Api\V1\LessonStatus\StoreLessonStatusRequest;
use App\Http\Requests\Api\V1\LessonStatus\UpdateLessonStatusRequest;
use App\Http\Resources\Api\V1\LessonStatus\LessonStatusCollection;
use App\Http\Resources\Api\V1\LessonStatus\LessonStatusResource;
use App\Services\Api\V1\LessonStatusService;
use Illuminate\Http\JsonResponse;

class LessonStatusController extends Controller
{
    public function __construct(protected LessonStatusService $lessonStatusService)
    {
    }

    public function index(IndexLessonStatusRequest $request): LessonStatusCollection
    {
        $perPage = max(1, min(100, (int) $request->integer('per_page', 15)));
        $items = $this->lessonStatusService->paginate($perPage);

        return new LessonStatusCollection($items);
    }

    public function store(StoreLessonStatusRequest $request): JsonResponse
    {
        $lessonStatus = $this->lessonStatusService->create($request->validated());

        return (new LessonStatusResource($lessonStatus))
            ->response()
            ->setStatusCode(201);
    }

    public function show(ShowLessonStatusRequest $request, LessonStatus $lessonStatus): LessonStatusResource
    {
        return new LessonStatusResource($this->lessonStatusService->find($lessonStatus));
    }

    public function update(UpdateLessonStatusRequest $request, LessonStatus $lessonStatus): LessonStatusResource
    {
        $updated = $this->lessonStatusService->update($lessonStatus, $request->validated());

        return new LessonStatusResource($updated);
    }

    public function destroy(DestroyLessonStatusRequest $request, LessonStatus $lessonStatus): JsonResponse
    {
        $this->lessonStatusService->delete($lessonStatus);

        return response()->json([
            'message' => 'Deleted successfully.',
        ]);
    }
}
