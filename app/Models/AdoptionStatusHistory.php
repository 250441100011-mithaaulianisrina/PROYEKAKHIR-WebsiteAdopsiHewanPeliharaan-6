<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdoptionStatusHistory extends Model
{
    protected $fillable = [
        'adoption_application_id',
        'changed_by',
        'old_status',
        'new_status',
        'notes',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(
            AdoptionApplication::class,
            'adoption_application_id'
        );
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
