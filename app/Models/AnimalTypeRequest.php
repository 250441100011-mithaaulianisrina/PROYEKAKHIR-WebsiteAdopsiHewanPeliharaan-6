<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnimalTypeRequest extends Model
{
    protected $fillable = [
        'animal_category_id',
        'user_id',
        'animal_id',
        'adoption_announcement_id',
        'requested_name',
        'reason',
        'status',
        'reviewer_id',
        'reviewer_notes',
        'reviewed_at',
        'resolved_animal_type_id',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(AnimalCategory::class, 'animal_category_id');
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class, 'animal_id');
    }

    public function adoptionAnnouncement(): BelongsTo
    {
        return $this->belongsTo(AdoptionAnnouncement::class, 'adoption_announcement_id');
    }

    public function resolvedAnimalType(): BelongsTo
    {
        return $this->belongsTo(AnimalType::class, 'resolved_animal_type_id');
    }
}
