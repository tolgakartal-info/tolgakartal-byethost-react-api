<?php

namespace App\Models\Api\V1;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    use HasFactory;

    protected $table = 'announcements';

    protected $fillable = [
        'title',
        'content',
        'priority_id',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'priority_id' => 'integer',
        'created_at' => 'date',
        'updated_at' => 'date',
    ];

    public function priority(): BelongsTo
    {
        return $this->belongsTo(Priority::class);
    }
}