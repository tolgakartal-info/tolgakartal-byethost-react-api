<?php

namespace Database\Factories\Api\V1;

use App\Models\Api\V1\FileCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class FileCategoryFactory extends Factory
{
    protected $model = FileCategory::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'content' => fake()->paragraph(),
        ];
    }
}
