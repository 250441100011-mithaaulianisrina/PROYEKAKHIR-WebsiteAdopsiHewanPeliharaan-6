<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    protected $fillable = [
        'author_id',
        'title',
        'slug',
        'category',
        'excerpt',
        'content',
        'thumbnail_path',
        'is_published',
        'status',
        'published_at',
        'scheduled_at',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'scheduled_at' => 'datetime',
            'views_count' => 'integer',
        ];
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)
            ->where(function ($q) {
                $q->where('status', 'published')->orWhereNull('status');
            })
            ->where(function ($q) {
                $q->whereNull('scheduled_at')->orWhere('scheduled_at', '<=', now());
            });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail_path && file_exists(public_path('storage/' . $this->thumbnail_path))) {
            return asset('storage/' . $this->thumbnail_path);
        }
        return asset('images/default-article.jpg');
    }
}
