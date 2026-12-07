<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Api\V1\Priority;
use App\Http\Requests\Api\V1\Priority\DestroyPriorityRequest;
use App\Http\Requests\Api\V1\Priority\IndexPriorityRequest;
use App\Http\Requests\Api\V1\Priority\ShowPriorityRequest;
use App\Http\Requests\Api\V1\Priority\StorePriorityRequest;
use App\Http\Requests\Api\V1\Priority\UpdatePriorityRequest;
use App\Http\Resources\Api\V1\Priority\PriorityCollection;
use App\Http\Resources\Api\V1\Priority\PriorityResource;
use App\Services\Api\V1\PriorityService;
use Illuminate\Http\JsonResponse;

class PriorityController extends Controller
{
    public function __construct(protected PriorityService $priorityService)
    {
    }
    
    /**
     *  Get List Priority
     */
    public function index(IndexPriorityRequest $request): PriorityCollection
    {
        $items = $this->priorityService->getAll();

        return new PriorityCollection($items);
    }

    /**
     *  Add New Priority
     */
    public function store(StorePriorityRequest $request): JsonResponse
    {
        $priority = $this->priorityService->create($request->validated());

        return (new PriorityResource($priority))
            ->response()
            ->setStatusCode(201);
    }

    /**
     *  Get Priority By Id
     */
    public function show(ShowPriorityRequest $request, Priority $priority): PriorityResource
    {
        return new PriorityResource($this->priorityService->find($priority));
    }

    /**
     *  Update Priority
     */
    public function update(UpdatePriorityRequest $request, Priority $priority): PriorityResource
    {
        $updated = $this->priorityService->update($priority, $request->validated());

        return new PriorityResource($updated);
    }

    /**
     *  Delete Priority
     */
    public function destroy(DestroyPriorityRequest $request, Priority $priority): JsonResponse
    {
        $this->priorityService->delete($priority);

        return response()->json([
            'message' => 'Deleted successfully.',
        ]);
    }
}
