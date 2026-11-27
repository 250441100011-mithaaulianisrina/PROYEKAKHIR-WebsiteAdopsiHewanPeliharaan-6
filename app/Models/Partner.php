<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Partner extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'type',
        'contact_person',
        'phone',
        'whatsapp',
        'email',
        'website',
        'social_links',
        'logo_path',
        'cover_photo_path',
        'address',
        'city',
        'province',
        'description',
        'services_description',
        'partnership_status',
        'is_verified',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'is_verified' => 'boolean',
            'social_links' => 'array',
        ];
    }

    public function coordinations(): HasMany
    {
        return $this->hasMany(PartnerCoordination::class);
    }

    public function getLogoUrlAttribute(): string
    {
        if ($this->logo_path && file_exists(public_path('storage/' . $this->logo_path))) {
            return asset('storage/' . $this->logo_path);
        }
        return asset('images/default-shelter.png');
    }
}
