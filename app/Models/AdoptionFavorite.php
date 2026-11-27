<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdoptionFavorite extends Model
{
    protected $fillable = [
        'user_id',
        'adoption_announcement_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function announcement(): BelongsTo
    {
        return $this->belongsTo(
            AdoptionAnnouncement::class,
            'adoption_announcement_id'
        );
    }
}
