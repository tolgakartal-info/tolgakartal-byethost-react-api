<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Note;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'page'     => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'search'   => ['sometimes', 'nullable', 'string', 'max:255'],
            'sort_by'  => ['sometimes', 'string', 'in:id,title,created_at,updated_at'],
            'sort_dir' => ['sometimes', 'string', 'in:asc,desc'],
        ]);

        try {
            $page     = $validated['page'] ?? 1;
            $perPage  = $validated['per_page'] ?? 15;
            $search   = trim((string) ($validated['search'] ?? ''));
            $sortBy   = $validated['sort_by'] ?? 'created_at';
            $sortDir  = $validated['sort_dir'] ?? 'desc';

            $notes = Note::query()
                ->when($search !== '', function ($query) use ($search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('title', 'like', "%{$search}%")
                            ->orWhere('content', 'like', "%{$search}%");
                    });
                })
                ->orderBy($sortBy, $sortDir)
                ->paginate(perPage: $perPage, page: $page);

            return response()->json([
                'message' => 'Notlar başarıyla listelendi.',
                'data'    => $notes->items(),
                'meta'    => [
                    'current_page' => $notes->currentPage(),
                    'per_page'     => $notes->perPage(),
                    'from'         => $notes->firstItem(),
                    'to'           => $notes->lastItem(),
                    'total'        => $notes->total(),
                    'last_page'    => $notes->lastPage(),
                    'sort_by'      => $sortBy,
                    'sort_dir'     => $sortDir,
                ],
                'links'   => [
                    'first' => $notes->url(1),
                    'last'  => $notes->url($notes->lastPage()),
                    'prev'  => $notes->previousPageUrl(),
                    'next'  => $notes->nextPageUrl(),
                ],
            ], 200);
        } catch (Throwable $e) {
            Log::error('Note index hatasi', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile() . ':' . $e->getLine(),
            ]);

            return response()->json([
                'message' => 'Notlar listelenirken bir hata oluştu.',
                'error'   => $e->getMessage(),
                'file'    => $e->getFile() . ':' . $e->getLine(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        try {
            $note = Note::find($id);

            if (! $note) {
                return response()->json([
                    'message' => 'Not bulunamadı.',
                ], 404);
            }

            return response()->json([
                'message' => 'Not başarıyla getirildi.',
                'data'    => $note,
            ], 200);
        } catch (Throwable $e) {
            Log::error('Note show hatasi', [
                'id'      => $id,
                'message' => $e->getMessage(),
                'file'    => $e->getFile() . ':' . $e->getLine(),
            ]);

            return response()->json([
                'message' => 'Not getirilirken bir hata oluştu.',
                'error'   => $e->getMessage(),
                'file'    => $e->getFile() . ':' . $e->getLine(),
            ], 500);
        }
    }

    /**
     * Add the specified new source to the storage area.
     */

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title'   => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);

        try {
            Log::info('Note store basladi', [
                'db'        => DB::getDatabaseName(),
                'validated' => $validated,
            ]);

            $note = Note::create($validated);

            Log::info('Note store bitti', [
                'id'          => $note->id,
                'count_after' => Note::count(),
            ]);

            return response()->json([
                'message' => 'Not başarıyla oluşturuldu.',
                'data'    => $note,
            ], 201);
        } catch (Throwable $e) {
            Log::error('Note store hatasi', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile() . ':' . $e->getLine(),
            ]);

            return response()->json([
                'message' => 'Not kaydedilirken bir hata oluştu.',
                'error'   => $e->getMessage(),
                'file'    => $e->getFile() . ':' . $e->getLine(),
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $validated = $request->validate([
            'title'   => ['sometimes', 'required', 'string', 'max:255'],
            'content' => ['sometimes', 'required', 'string'],
        ]);

        try {
            $note = Note::find($id);

            if (! $note) {
                return response()->json([
                    'message' => 'Not bulunamadı.',
                ], 404);
            }

            if ($validated === []) {
                return response()->json([
                    'message' => 'Güncellenecek en az bir alan göndermelisin.',
                ], 422);
            }

            Log::info('Note update basladi', [
                'db'        => DB::getDatabaseName(),
                'id'        => $note->id,
                'validated' => $validated,
            ]);

            $note->update($validated);

            Log::info('Note update bitti', [
                'id' => $note->id,
            ]);

            return response()->json([
                'message' => 'Not başarıyla güncellendi.',
                'data'    => $note->fresh(),
            ], 200);
        } catch (Throwable $e) {
            Log::error('Note update hatasi', [
                'id'      => $id,
                'message' => $e->getMessage(),
                'file'    => $e->getFile() . ':' . $e->getLine(),
            ]);

            return response()->json([
                'message' => 'Not güncellenirken bir hata oluştu.',
                'error'   => $e->getMessage(),
                'file'    => $e->getFile() . ':' . $e->getLine(),
            ], 500);
        }
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $note = Note::find($id);

            if (! $note) {
                return response()->json([
                    'message' => 'Not bulunamadı.',
                ], 404);
            }

            Log::info('Note destroy basladi', [
                'db' => DB::getDatabaseName(),
                'id' => $note->id,
            ]);

            $deletedId = $note->id;
            $note->delete();

            Log::info('Note destroy bitti', [
                'id'          => $deletedId,
                'count_after' => Note::count(),
            ]);

            return response()->json([
                'message' => 'Not başarıyla silindi.',
                'data'    => [
                    'id' => $deletedId,
                ],
            ], 200);
        } catch (Throwable $e) {
            Log::error('Note destroy hatasi', [
                'id'      => $id,
                'message' => $e->getMessage(),
                'file'    => $e->getFile() . ':' . $e->getLine(),
            ]);

            return response()->json([
                'message' => 'Not silinirken bir hata oluştu.',
                'error'   => $e->getMessage(),
                'file'    => $e->getFile() . ':' . $e->getLine(),
            ], 500);
        }
    }
}