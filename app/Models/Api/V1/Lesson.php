<?php

namespace App\Models\Api\V1;

use App\Models\Api\V1\Grade;
use App\Models\Api\V1\LessonStatus;
use App\Models\Api\V1\Term;
use Database\Factories\Api\V1\LessonFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lesson extends Model
{
    use HasFactory;

    protected $table = 'lessons';

    protected $fillable = [
        'term_id',
        'grade_id',
        'title',
        'week',
        'name',
        'content',
        'lesson_status_id',
    ];

    public function term(): BelongsTo
    {
        return $this->belongsTo(Term::class, 'term_id');
    }

    public function grade(): BelongsTo
    {
        return $this->belongsTo(Grade::class, 'grade_id');
    }

    public function lesson_status(): BelongsTo
    {
        return $this->belongsTo(LessonStatus::class, 'lesson_status_id');
    }

    protected static function newFactory(): LessonFactory
    {
        return LessonFactory::new();
    }
} 