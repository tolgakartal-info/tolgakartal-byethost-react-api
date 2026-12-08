<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Api\V1\FileCategory;
use App\Http\Requests\Api\V1\FileCategory\DestroyFileCategoryRequest;
use App\Http\Requests\Api\V1\FileCategory\IndexFileCategoryRequest;
use App\Http\Requests\Api\V1\FileCategory\ShowFileCategoryRequest;
use App\Http\Requests\Api\V1\FileCategory\StoreFileCategoryRequest;
use App\Http\Requests\Api\V1\FileCategory\UpdateFileCategoryRequest;
use App\Http\Resources\Api\V1\FileCategory\FileCategoryCollection;
use App\Http\Resources\Api\V1\FileCategory\FileCategoryResource;
use App\Services\Api\V1\FileCategoryService;
use Illuminate\Http\JsonResponse;

class FileCategoryController extends Controller
{
    public function __construct(protected FileCategoryService $fileCategoryService)
    {
    }

    public function index(IndexFileCategoryRequest $request): FileCategoryCollection
    {
        $perPage = max(1, min(100, (int) $request->integer('per_page', 15)));
        $items = $this->fileCategoryService->paginate($perPage);

        return new FileCategoryCollection($items);
    }

    public function store(StoreFileCategoryRequest $request): JsonResponse
    {
        $fileCategory = $this->fileCategoryService->create($request->validated());

        return (new FileCategoryResource($fileCategory))
            ->response()
            ->setStatusCode(201);
    }

    public function show(ShowFileCategoryRequest $request, FileCategory $fileCategory): FileCategoryResource
    {
        return new FileCategoryResource($this->fileCategoryService->find($fileCategory));
    }

    public function update(UpdateFileCategoryRequest $request, FileCategory $fileCategory): FileCategoryResource
    {
        $updated = $this->fileCategoryService->update($fileCategory, $request->validated());

        return new FileCategoryResource($updated);
    }

    public function destroy(DestroyFileCategoryRequest $request, FileCategory $fileCategory): JsonResponse
    {
        $this->fileCategoryService->delete($fileCategory);

        return response()->json([
            'message' => 'Deleted successfully.',
        ]);
    }
}
