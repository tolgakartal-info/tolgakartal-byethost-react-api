<?php

namespace App\Models\Api\V2;

use Database\Factories\Api\V2\LessonFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;

    protected $table = 'lessons';

    protected $fillable = [
        'grade_id',
        'title',
        'name',
        'content',
        'lesson_status_id',
    ];

    protected static function newFactory(): LessonFactory
    {
        return LessonFactory::new();
    }
}
