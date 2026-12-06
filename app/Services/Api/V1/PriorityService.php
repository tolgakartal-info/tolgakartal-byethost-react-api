<?php

namespace App\Services\Api\V1;

use App\Models\Api\V1\Priority;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class PriorityService
{
    public function getAll(): Collection
    {
        return Priority::query()
            ->orderByRaw('updated_at IS NULL, updated_at DESC')
            ->orderByDesc('id')
            ->get();
    }

    public function find(Priority $priority): Priority
    {
        return $priority;
    }

    public function create(array $data): Priority
    {
        return Priority::query()->create($data);
    }

    public function update(Priority $priority, array $data): Priority
    {
        $priority->update($data);

        return $priority->fresh();
    }

    public function delete(Priority $priority): void
    {
        $priority->delete();
    }
}
