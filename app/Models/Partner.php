<?php

namespace App\Models;

use App\Support\MediaUrl;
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
        return MediaUrl::partner($this->logo_path);
    }
}
