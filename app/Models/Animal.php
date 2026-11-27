<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Animal extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'animal_type_id',
        'name',
        'breed',
        'sex',
        'birth_date',
        'age_description',
        'description',
        'health_condition',
        'special_needs',
        'vaccination_status',
        'sterilization_status',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function animalType(): BelongsTo
    {
        return $this->belongsTo(AnimalType::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(AnimalPhoto::class);
    }

    public function adoptionAnnouncements(): HasMany
    {
        return $this->hasMany(AdoptionAnnouncement::class);
    }
}
