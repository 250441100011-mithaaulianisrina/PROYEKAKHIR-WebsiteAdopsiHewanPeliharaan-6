<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AdoptionApplication extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'adoption_announcement_id',
        'applicant_id',
        'reason',
        'experience',
        'living_environment',
        'care_plan',
        'status',
        'review_notes',
        'submitted_at',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function announcement(): BelongsTo
    {
        return $this->belongsTo(
            AdoptionAnnouncement::class,
            'adoption_announcement_id'
        );
    }

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'applicant_id');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(AdoptionStatusHistory::class);
    }

    public function handover(): HasOne
    {
        return $this->hasOne(AdoptionHandover::class);
    }

    public function conversation(): HasOne
    {
        return $this->hasOne(Conversation::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ApplicationDocument::class);
    }

    public function getApplicantPhoneAttribute(): ?string
    {
        return $this->applicant?->phone;
    }

    public function getApplicantCityAttribute(): ?string
    {
        return $this->applicant?->city;
    }

    public function getApplicantAddressAttribute(): ?string
    {
        return $this->applicant?->address;
    }

    public function getMotivationAttribute(): ?string
    {
        return $this->reason;
    }

    public function getPetExperienceAttribute(): ?string
    {
        return $this->experience;
    }

    public function getHousingTypeAttribute(): ?string
    {
        if (!empty($this->living_environment) && preg_match('/Status tempat tinggal:\s*([^.\n]+)/i', $this->living_environment, $m)) {
            return trim($m[1]);
        }

        return null;
    }

    public function getHousingPermissionAttribute(): string
    {
        if (!empty($this->living_environment)) {
            if (str_contains($this->living_environment, 'Ya (Diizinkan)')) {
                return 'yes';
            }
            if (str_contains($this->living_environment, 'Tidak')) {
                return 'no';
            }
        }

        return 'uncertain';
    }
}
