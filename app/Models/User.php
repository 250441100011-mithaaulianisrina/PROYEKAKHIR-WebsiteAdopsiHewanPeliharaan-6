<?php

namespace App\Models;

use App\Notifications\AnimalFriendsResetPassword;
use App\Support\MediaUrl;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'avatar',
        'address',
        'city',
        'province',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new AnimalFriendsResetPassword($token));
    }

    public function animals(): HasMany
    {
        return $this->hasMany(Animal::class);
    }

    public function adoptionApplications(): HasMany
    {
        return $this->hasMany(
            AdoptionApplication::class,
            'applicant_id'
        );
    }

    public function adoptionFavorites(): HasMany
    {
        return $this->hasMany(AdoptionFavorite::class);
    }

    public function ownedConversations(): HasMany
    {
        return $this->hasMany(Conversation::class, 'owner_id');
    }

    public function adoptedConversations(): HasMany
    {
        return $this->hasMany(Conversation::class, 'adopter_id');
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function animalTypeRequests(): HasMany
    {
        return $this->hasMany(AnimalTypeRequest::class);
    }

    public function partnerCoordinations(): HasMany
    {
        return $this->hasMany(PartnerCoordination::class, 'staff_id');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class, 'author_id');
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar && (str_starts_with($this->avatar, 'http://') || str_starts_with($this->avatar, 'https://'))) {
            return $this->avatar;
        }

        if ($this->avatar) {
            return MediaUrl::forStoragePath($this->avatar, 'images/category-dog.jpg');
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=233d32&color=fcfaf5&bold=true';
    }
}
