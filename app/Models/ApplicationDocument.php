<?php

namespace App\Models;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationDocument extends Model
{
    protected $fillable = [
        'adoption_application_id',
        'document_type',
        'file_path',
        'original_name',
        'file_size',
        'mime_type',
        'notes',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(AdoptionApplication::class, 'adoption_application_id');
    }

    public function getFileUrlAttribute(): string
    {
        return MediaUrl::document($this->file_path);
    }
}
