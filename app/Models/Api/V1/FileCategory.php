<?php

namespace App\Models\Api\V1;

use Database\Factories\Api\V1\FileCategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FileCategory extends Model
{
    use HasFactory;

    protected $table = 'file_categories';

    protected $fillable = [
        'title',
        'content',
    ];

    protected static function newFactory(): FileCategoryFactory
    {
        return FileCategoryFactory::new();
    }
}
