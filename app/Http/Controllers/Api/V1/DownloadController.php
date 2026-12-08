<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Api\V1\Download;
use App\Http\Requests\Api\V1\Download\DestroyDownloadRequest;
use App\Http\Requests\Api\V1\Download\IndexDownloadRequest;
use App\Http\Requests\Api\V1\Download\ShowDownloadRequest;
use App\Http\Requests\Api\V1\Download\StoreDownloadRequest;
use App\Http\Requests\Api\V1\Download\UpdateDownloadRequest;
use App\Http\Resources\Api\V1\Download\DownloadCollection;
use App\Http\Resources\Api\V1\Download\DownloadResource;
use App\Services\Api\V1\DownloadService;
use Illuminate\Http\JsonResponse;

class DownloadController extends Controller
{
    public function __construct(protected DownloadService $downloadService)
    {
    }

    public function index(IndexDownloadRequest $request): DownloadCollection
    {
        $perPage = max(1, min(100, (int) $request->integer('per_page', 15)));
        $items = $this->downloadService->paginate($perPage);

        return new DownloadCollection($items);
    }

    public function store(StoreDownloadRequest $request): JsonResponse
    {
        $download = $this->downloadService->create($request->validated());

        return (new DownloadResource($download))
            ->response()
            ->setStatusCode(201);
    }

    public function show(ShowDownloadRequest $request, Download $download): DownloadResource
    {
        return new DownloadResource($this->downloadService->find($download));
    }

    public function update(UpdateDownloadRequest $request, Download $download): DownloadResource
    {
        $updated = $this->downloadService->update($download, $request->validated());

        return new DownloadResource($updated);
    }

    public function destroy(DestroyDownloadRequest $request, Download $download): JsonResponse
    {
        $this->downloadService->delete($download);

        return response()->json([
            'message' => 'Deleted successfully.',
        ]);
    }
}
