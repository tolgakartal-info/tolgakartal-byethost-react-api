<?php

namespace Database\Factories\Api\V1;

use App\Models\Api\V1\Grade;
use Illuminate\Database\Eloquent\Factories\Factory;

class GradeFactory extends Factory
{
    protected $model = Grade::class;

    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            '5. Sınıf',
            '6. Sınıf',
        ]);

        return [
            'name' => $name,
            'short_name' => Str::before($name, ' '),
            'slug' => Str::slug($name, '-', 'tr'),
        ];
    }
}
