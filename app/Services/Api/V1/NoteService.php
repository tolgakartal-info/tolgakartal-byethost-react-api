<?php

namespace App\Services\Api\V1;

use App\Models\Api\V1\Note;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class NoteService
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Note::query()->latest()->paginate($perPage);
    }

    public function find(Note $note): Note
    {
        return $note;
    }

    public function create(array $data): Note
    {
        return Note::query()->create($data);
    }

    public function update(Note $note, array $data): Note
    {
        $note->update($data);

        return $note->fresh();
    }

    public function delete(Note $note): void
    {
        $note->delete();
    }
}
