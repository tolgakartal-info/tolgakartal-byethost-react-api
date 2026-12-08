<?php

namespace App\Models\Api\V1;

use Database\Factories\Api\V1\FileTypeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FileType extends Model
{
    use HasFactory;

    protected $table = 'file_types';

    protected $fillable = [
        'title',
        'content',
    ];

    protected static function newFactory(): FileTypeFactory
    {
        return FileTypeFactory::new();
    }
}
