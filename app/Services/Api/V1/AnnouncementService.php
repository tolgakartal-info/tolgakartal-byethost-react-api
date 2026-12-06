<?php

namespace App\Services\Api\V1;

use App\Models\Api\V1\Announcement;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AnnouncementService
{
    public function paginate(int $perPage = 15, ?string $gradeSlug = null): LengthAwarePaginator
    {
        return Announcement::query()
            ->with(['grade', 'priority'])
            ->when($gradeSlug, function ($query, string $slug) {
                $query->whereHas('grade', function ($q) use ($slug) {
                    $q->where('slug', $slug);
                });
            })
            ->latest('id')
            ->paginate($perPage);
    }

    public function findById(int $id): Announcement
    {
        return Announcement::query()
            ->with('grade')
            ->with('priority')
            ->findOrFail($id);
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