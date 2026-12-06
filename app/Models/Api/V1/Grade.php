<?php

namespace App\Models\Api\V1;

use Database\Factories\Api\V1\GradeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $table = 'grades';

    protected $fillable = [
        'name',
        'short_name',
        'slug',
    ];

    protected static function newFactory(): GradeFactory
    {
        return GradeFactory::new();
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class);
    }
}
