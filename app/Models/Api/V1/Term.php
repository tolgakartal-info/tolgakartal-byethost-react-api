<?php

namespace App\Models\Api\V1;

use Database\Factories\Api\V1\TermFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Term extends Model
{
    use HasFactory;

    protected $table = 'terms';

    protected $fillable = [
        'year_range',
        'name',
    ];

    protected static function newFactory(): TermFactory
    {
        return TermFactory::new();
    }
}
