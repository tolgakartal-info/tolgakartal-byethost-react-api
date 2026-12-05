<?php

namespace App\Models\Api\V1;

use Database\Factories\Api\V1\LessonStatusFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LessonStatus extends Model
{
    use HasFactory;

    protected $table = 'lesson_statuses';

    protected $fillable = [
        'name'
    ];

    protected static function newFactory(): LessonStatusFactory
    {
        return LessonStatusFactory::new();
    }
}
