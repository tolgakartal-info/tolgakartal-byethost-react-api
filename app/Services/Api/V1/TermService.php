<?php

namespace App\Services\Api\V1;

use App\Models\Api\V1\Term;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TermService
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Term::query()->latest()->paginate($perPage);
    }

    public function find(Term $term): Term
    {
        return $term;
    }

    public function create(array $data): Term
    {
        return Term::query()->create($data);
    }

    public function update(Term $term, array $data): Term
    {
        $term->update($data);

        return $term->fresh();
    }

    public function delete(Term $term): void
    {
        $term->delete();
    }
}
