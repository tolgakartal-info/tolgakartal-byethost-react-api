<?php

namespace App\Models\Api\V1;

use Database\Factories\Api\V1\DownloadFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Download extends Model
{
    use HasFactory;

    protected $table = 'downloads';

    protected $fillable = [
        'title',
        'content',
    ];

    protected static function newFactory(): DownloadFactory
    {
        return DownloadFactory::new();
    }

    public function file_type(): BelongsTo
    {
        return $this->belongsTo(FileType::class, 'file_type_id');
    }

    public function file_category(): BelongsTo
    {
        return $this->belongsTo(FileCategory::class, 'file_category_id');
    }

}
