<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnnouncementChangeHistory extends Model
{
    protected $fillable = [
        'adoption_announcement_id',
        'changed_by',
        'change_type',
        'old_value',
        'new_value',
        'reason',
        'owner_approved',
    ];

    protected function casts(): array
    {
        return [
            'owner_approved' => 'boolean',
        ];
    }

    public function announcement(): BelongsTo
    {
        return $this->belongsTo(AdoptionAnnouncement::class, 'adoption_announcement_id');
    }

    public function changer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function getChangeTypeLabelAttribute(): string
    {
        return match ($this->change_type) {
            'deadline' => 'Deadline',
            'urgency' => 'Urgensi',
            'status' => 'Status Pengumuman',
            default => ucfirst((string) $this->change_type),
        };
    }
}
