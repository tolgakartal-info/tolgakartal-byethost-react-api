<?php

namespace Database\Factories\Api\V1;

use App\Models\Api\V1\LessonStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class LessonStatusFactory extends Factory
{
    protected $model = LessonStatus::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'content' => fake()->paragraph(),
        ];
    }
}
