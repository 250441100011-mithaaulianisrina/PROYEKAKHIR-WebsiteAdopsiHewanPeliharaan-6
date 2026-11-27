<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartnerCoordination extends Model
{
    protected $fillable = [
        'partner_id',
        'adoption_announcement_id',
        'staff_id',
        'contact_date',
        'contact_method',
        'purpose',
        'outcome',
        'staff_notes',
        'follow_up_status',
    ];

    protected function casts(): array
    {
        return [
            'contact_date' => 'datetime',
        ];
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function announcement(): BelongsTo
    {
        return $this->belongsTo(AdoptionAnnouncement::class, 'adoption_announcement_id');
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }
}
