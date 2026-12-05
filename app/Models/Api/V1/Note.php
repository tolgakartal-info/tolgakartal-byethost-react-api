<?php

namespace App\Models\Api\V1;

use Database\Factories\Api\V1\NoteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use HasFactory;

    protected $table = 'notes';

    protected $fillable = [
        'title',
        'content',
    ];

    protected static function newFactory(): NoteFactory
    {
        return NoteFactory::new();
    }
}
