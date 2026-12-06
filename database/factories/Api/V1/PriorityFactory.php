<?php

namespace Database\Factories\Api\V1;

use App\Models\Api\V1\Priority;
use Illuminate\Database\Eloquent\Factories\Factory;

class PriorityFactory extends Factory
{
    protected $model = Priority::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(100),
        ];
    }
}
