<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Api\V1\FileType;
use App\Http\Requests\Api\V1\FileType\DestroyFileTypeRequest;
use App\Http\Requests\Api\V1\FileType\IndexFileTypeRequest;
use App\Http\Requests\Api\V1\FileType\ShowFileTypeRequest;
use App\Http\Requests\Api\V1\FileType\StoreFileTypeRequest;
use App\Http\Requests\Api\V1\FileType\UpdateFileTypeRequest;
use App\Http\Resources\Api\V1\FileType\FileTypeCollection;
use App\Http\Resources\Api\V1\FileType\FileTypeResource;
use App\Services\Api\V1\FileTypeService;
use Illuminate\Http\JsonResponse;

class FileTypeController extends Controller
{
    public function __construct(protected FileTypeService $fileTypeService)
    {
    }

    public function index(IndexFileTypeRequest $request): FileTypeCollection
    {
        $perPage = max(1, min(100, (int) $request->integer('per_page', 15)));
        $items = $this->fileTypeService->paginate($perPage);

        return new FileTypeCollection($items);
    }

    public function store(StoreFileTypeRequest $request): JsonResponse
    {
        $fileType = $this->fileTypeService->create($request->validated());

        return (new FileTypeResource($fileType))
            ->response()
            ->setStatusCode(201);
    }

    public function show(ShowFileTypeRequest $request, FileType $fileType): FileTypeResource
    {
        return new FileTypeResource($this->fileTypeService->find($fileType));
    }

    public function update(UpdateFileTypeRequest $request, FileType $fileType): FileTypeResource
    {
        $updated = $this->fileTypeService->update($fileType, $request->validated());

        return new FileTypeResource($updated);
    }

    public function destroy(DestroyFileTypeRequest $request, FileType $fileType): JsonResponse
    {
        $this->fileTypeService->delete($fileType);

        return response()->json([
            'message' => 'Deleted successfully.',
        ]);
    }
}
