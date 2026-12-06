<?php

namespace App\Services\Api\V1;

use App\Models\Api\V1\Announcement;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AnnouncementService
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Announcement::query()
            ->with('priority')
            ->latest('id')
            ->paginate($perPage);
    }

    public function find(Announcement $announcement): Announcement
    {
        return $announcement->load('priority');
    }

    public function create(array $data): Announcement
    {
        $announcement = Announcement::query()->create($data);

        return $announcement->load('priority');
    }

    public function update(Announcement $announcement, array $data): Announcement
    {
        $announcement->update($data);

        return $announcement->fresh(['priority']);
    }

    public function delete(Announcement $announcement): void
    {
        $announcement->delete();
    }
}