<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Api\V1\Term;
use App\Http\Requests\Api\V1\Term\DestroyTermRequest;
use App\Http\Requests\Api\V1\Term\IndexTermRequest;
use App\Http\Requests\Api\V1\Term\ShowTermRequest;
use App\Http\Requests\Api\V1\Term\StoreTermRequest;
use App\Http\Requests\Api\V1\Term\UpdateTermRequest;
use App\Http\Resources\Api\V1\Term\TermCollection;
use App\Http\Resources\Api\V1\Term\TermResource;
use App\Services\Api\V1\TermService;
use Illuminate\Http\JsonResponse;

class TermController extends Controller
{
    public function __construct(protected TermService $termService)
    {
    }

    public function index(IndexTermRequest $request): TermCollection
    {
        $perPage = max(1, min(100, (int) $request->integer('per_page', 15)));
        $items = $this->termService->paginate($perPage);

        return new TermCollection($items);
    }

    public function store(StoreTermRequest $request): JsonResponse
    {
        $term = $this->termService->create($request->validated());

        return (new TermResource($term))
            ->response()
            ->setStatusCode(201);
    }

    public function show(ShowTermRequest $request, Term $term): TermResource
    {
        return new TermResource($this->termService->find($term));
    }

    public function update(UpdateTermRequest $request, Term $term): TermResource
    {
        $updated = $this->termService->update($term, $request->validated());

        return new TermResource($updated);
    }

    public function destroy(DestroyTermRequest $request, Term $term): JsonResponse
    {
        $this->termService->delete($term);

        return response()->json([
            'message' => 'Deleted successfully.',
        ]);
    }
}
