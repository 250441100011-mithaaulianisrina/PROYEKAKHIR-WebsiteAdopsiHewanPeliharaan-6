<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnnouncementReview extends Model
{
    protected $fillable = [
        'adoption_announcement_id',
        'reviewer_id',
        'decision',
        'notes',
    ];

    public function announcement(): BelongsTo
    {
        return $this->belongsTo(
            AdoptionAnnouncement::class,
            'adoption_announcement_id'
        );
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }
}
