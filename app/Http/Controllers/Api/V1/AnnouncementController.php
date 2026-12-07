<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Announcement\DestroyAnnouncementRequest;
use App\Http\Requests\Api\V1\Announcement\IndexAnnouncementRequest;
use App\Http\Requests\Api\V1\Announcement\ShowAnnouncementRequest;
use App\Http\Requests\Api\V1\Announcement\StoreAnnouncementRequest;
use App\Http\Requests\Api\V1\Announcement\UpdateAnnouncementRequest;
use App\Http\Resources\Api\V1\Announcement\AnnouncementCollection;
use App\Http\Resources\Api\V1\Announcement\AnnouncementResource;
use App\Models\Api\V1\Announcement;
use App\Services\Api\V1\AnnouncementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function __construct(protected AnnouncementService $announcementService)
    {
    }

    /**
     *  Get List Announcements Pagination
     */
    public function index(IndexAnnouncementRequest $request): AnnouncementCollection
    {
        $perPage = max(1, min(100, (int) $request->integer('per_page', 15)));
        $gradeSlug = $request->string('grade')->trim()->toString();

        $items = $this->announcementService->paginate(
            perPage: $perPage,
            gradeSlug: $gradeSlug !== '' ? $gradeSlug : null
        );

        return new AnnouncementCollection($items);
    }

    public function store(StoreAnnouncementRequest $request): JsonResponse
    {
        $announcement = $this->announcementService->create($request->validated());

        return (new AnnouncementResource($announcement))
            ->response()
            ->setStatusCode(201);
    }

    /**
     *  Get By Slug To List Announcements
     */

    public function bySlug(Request $request, string $slug): AnnouncementCollection
    {
        $perPage = max(1, min(100, (int) $request->integer('per_page', 15)));

        $items = $this->announcementService->paginate(
            perPage: $perPage,
            gradeSlug: $slug
        );

        return new AnnouncementCollection($items);
    }

    /**
     *  Get By Id To Announcement
     */
    public function show(ShowAnnouncementRequest $request, int $id): AnnouncementResource
    {
        $announcement = $this->announcementService->findById($id);

        return new AnnouncementResource($announcement);
    }

    /**
     *  Update Announcement
     */
    public function update(UpdateAnnouncementRequest $request, Announcement $announcement): AnnouncementResource
    {
        $updated = $this->announcementService->update($announcement, $request->validated());

        return new AnnouncementResource($updated);
    }

    /**
     *  Delete Announcement
     */
    public function destroy(DestroyAnnouncementRequest $request, Announcement $announcement): JsonResponse
    {
        $this->announcementService->delete($announcement);

        return response()->json([
            'message' => 'Deleted successfully.',
        ]);
    }
}