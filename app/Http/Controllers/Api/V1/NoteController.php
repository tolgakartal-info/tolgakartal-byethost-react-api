<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Api\V1\Note;
use App\Http\Requests\Api\V1\Note\DestroyNoteRequest;
use App\Http\Requests\Api\V1\Note\IndexNoteRequest;
use App\Http\Requests\Api\V1\Note\ShowNoteRequest;
use App\Http\Requests\Api\V1\Note\StoreNoteRequest;
use App\Http\Requests\Api\V1\Note\UpdateNoteRequest;
use App\Http\Resources\Api\V1\Note\NoteCollection;
use App\Http\Resources\Api\V1\Note\NoteResource;
use App\Services\Api\V1\NoteService;
use Illuminate\Http\JsonResponse;

class NoteController extends Controller
{
    public function __construct(protected NoteService $noteService)
    {
    }
    /**
     *  Get List Notes Pagination
     */
    public function index(IndexNoteRequest $request): NoteCollection
    {
        $perPage = max(1, min(100, (int) $request->integer('per_page', 15)));
        $items = $this->noteService->paginate($perPage);

        return new NoteCollection($items);
    }

    /**
     *  Get Add New Note
     */
    public function store(StoreNoteRequest $request): JsonResponse
    {
        $note = $this->noteService->create($request->validated());

        return (new NoteResource($note))
            ->response()
            ->setStatusCode(201);
    }

    /**
     *  Get By Id Note
     */
    public function show(ShowNoteRequest $request, Note $note): NoteResource
    {
        return new NoteResource($this->noteService->find($note));
    }

    /**
     *  Update Note
     */
    public function update(UpdateNoteRequest $request, Note $note): NoteResource
    {
        $updated = $this->noteService->update($note, $request->validated());

        return new NoteResource($updated);
    }

    /**
     *  Delete Note
     */
    public function destroy(DestroyNoteRequest $request, Note $note): JsonResponse
    {
        $this->noteService->delete($note);

        return response()->json([
            'message' => 'Deleted successfully.',
        ]);
    }
}
