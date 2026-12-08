<?php

namespace Database\Factories\Api\V1;

use App\Models\Api\V1\FileType;
use Illuminate\Database\Eloquent\Factories\Factory;

class FileTypeFactory extends Factory
{
    protected $model = FileType::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'content' => fake()->paragraph(),
        ];
    }
}
