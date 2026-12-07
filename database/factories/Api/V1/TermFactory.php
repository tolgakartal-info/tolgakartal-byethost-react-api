<?php

namespace Database\Factories\Api\V1;

use App\Models\Api\V1\Term;
use Illuminate\Database\Eloquent\Factories\Factory;

class TermFactory extends Factory
{
    protected $model = Term::class;

    public function definition(): array
    {
        return [
            'year_range' => fake()->sentence(3),
            'name' => fake()->sentence(3),
        ];
    }
}
