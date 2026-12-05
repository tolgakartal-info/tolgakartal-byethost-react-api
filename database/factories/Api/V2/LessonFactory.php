<?php

namespace Database\Factories\Api\V2;

use App\Models\Api\V2\Lesson;
use App\Models\Api\V2\Grade;
use Illuminate\Database\Eloquent\Factories\Factory;

class LessonFactory extends Factory
{
    protected $model = Lesson::class;

    public function definition(): array
    {
        return [
            'grade_id' => GradeClass::factory(),
            'title' => fake()->sentence(3),
            'name' =>fake()->sentence(3),
            'content' => fake()->paragraph(),
            'lesson_status_id' => LessonStatus::factory(),
        ];
    }
}

/*
[
            // Seçenek A: İlişkili modellerin Factory'si varsa (Önerilen)
            // 'class_id' => SchoolClass::factory(),
            // 'lesson_status_id' => LessonStatus::factory(),

            // Seçenek B: Doğrudan rastgele sayı/ID atamak istersen
            'class_id' => fake()->numberBetween(1, 10),
            'title' => fake()->sentence(3),
            'name' => fake()->sentence(3),
            'content' => fake()->paragraph(),
            'lesson_status_id' => fake()->numberBetween(1, 3),
        ];
        */