<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdoptionHandover extends Model
{
    protected $fillable = [
        'adoption_application_id',
        'owner_confirmed_by',
        'adopter_confirmed_by',
        'owner_confirmed_at',
        'adopter_confirmed_at',
        'status',
        'owner_notes',
        'adopter_notes',
        'staff_notes',
        'staff_completed_by',
        'staff_validated_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'owner_confirmed_at'  => 'datetime',
            'adopter_confirmed_at' => 'datetime',
            'staff_validated_at'  => 'datetime',
            'completed_at'        => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(
            AdoptionApplication::class,
            'adoption_application_id'
        );
    }

    public function ownerConfirmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_confirmed_by');
    }

    public function adopterConfirmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'adopter_confirmed_by');
    }

    public function staffCompleter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_completed_by');
    }

    /**
     * Apakah handover ini sudah bisa divalidasi staff?
     * (Kedua pihak sudah konfirmasi)
     */
    public function isReadyForValidation(): bool
    {
        return !is_null($this->owner_confirmed_at)
            && !is_null($this->adopter_confirmed_at)
            && $this->status !== 'completed';
    }

    /**
     * Label status yang mudah dibaca.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'waiting_confirmation' => 'Menunggu Konfirmasi',
            'partially_confirmed'  => 'Sebagian Dikonfirmasi',
            'completed'            => 'Resmi Teradopsi',
            default                => ucfirst($this->status),
        };
    }
}
