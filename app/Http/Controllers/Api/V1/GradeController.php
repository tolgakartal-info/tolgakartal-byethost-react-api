<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Api\V1\Grade;
use App\Http\Requests\Api\V1\Grade\DestroyGradeRequest;
use App\Http\Requests\Api\V1\Grade\IndexGradeRequest;
use App\Http\Requests\Api\V1\Grade\ShowGradeRequest;
use App\Http\Requests\Api\V1\Grade\StoreGradeRequest;
use App\Http\Requests\Api\V1\Grade\UpdateGradeRequest;
use App\Http\Resources\Api\V1\Grade\GradeCollection;
use App\Http\Resources\Api\V1\Grade\GradeResource;
use App\Services\Api\V1\GradeService;
use Illuminate\Http\JsonResponse;

class GradeController extends Controller
{
    public function __construct(protected GradeService $gradeService)
    {
    }

    public function index(IndexGradeRequest $request): GradeCollection
    {
        $perPage = max(1, min(100, (int) $request->integer('per_page', 15)));
        $items = $this->gradeService->paginate($perPage);

        return new GradeCollection($items);
    }

    public function store(StoreGradeRequest $request): JsonResponse
    {
        $grade = $this->gradeService->create($request->validated());

        return (new GradeResource($grade))
            ->response()
            ->setStatusCode(201);
    }

    public function show(ShowGradeRequest $request, Grade $grade): GradeResource
    {
        return new GradeResource($this->gradeService->find($grade));
    }

    public function update(UpdateGradeRequest $request, Grade $grade): GradeResource
    {
        $updated = $this->gradeService->update($grade, $request->validated());

        return new GradeResource($updated);
    }

    public function destroy(DestroyGradeRequest $request, Grade $grade): JsonResponse
    {
        $this->gradeService->delete($grade);

        return response()->json([
            'message' => 'Deleted successfully.',
        ]);
    }
}
