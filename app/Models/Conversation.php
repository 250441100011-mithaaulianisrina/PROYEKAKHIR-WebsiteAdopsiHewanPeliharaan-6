<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    public const STATUS_NEW_QUESTION = 'new_question';
    public const STATUS_IN_PROGRESS = 'in_progress';
    // Legacy aliases – nilai lama di DB masih aman, diremapping ke label baru
    public const STATUS_WAITING_OWNER = 'waiting_owner_confirmation';
    public const STATUS_WAITING_MEMBER = 'waiting_member_response';
    public const STATUS_WAITING_RESPONSE = 'waiting_response';
    public const STATUS_COMPLETED = 'completed';

    /**
     * Empat status utama yang ditampilkan dan dipilih tim.
     * Nilai lama (waiting_owner_confirmation, waiting_member_response) dipetakan ke label fallback.
     */
    public const STATUSES = [
        self::STATUS_NEW_QUESTION    => 'Pertanyaan Baru',
        self::STATUS_IN_PROGRESS     => 'Sedang Ditangani',
        self::STATUS_WAITING_RESPONSE => 'Menunggu Respons',
        self::STATUS_COMPLETED       => 'Selesai',
    ];

    public const OWNER_CONFIRMATION_NOT_CONTACTED = 'not_contacted';
    public const OWNER_CONFIRMATION_WAITING = 'contacted_waiting';
    public const OWNER_CONFIRMATION_CONFIRMED = 'confirmed';
    public const OWNER_CONFIRMATION_UNREACHABLE = 'unreachable';

    public const OWNER_CONFIRMATION_STATUSES = [
        self::OWNER_CONFIRMATION_NOT_CONTACTED => 'Belum Dihubungi',
        self::OWNER_CONFIRMATION_WAITING => 'Sudah Dihubungi (Menunggu Jawaban)',
        self::OWNER_CONFIRMATION_CONFIRMED => 'Sudah Dikonfirmasi Pemilik',
        self::OWNER_CONFIRMATION_UNREACHABLE => 'Pemilik Tidak Dapat Dihubungi',
    ];

    public const OWNER_CONFIRMATION_CHANNELS = [
        'WhatsApp',
        'Telepon',
        'Email',
        'Lainnya',
    ];

    protected $fillable = [
        'adoption_application_id',
        'adoption_announcement_id',
        'member_id',
        'owner_id',
        'adopter_id',
        'assigned_staff_id',
        'last_message_at',
        'last_message_by',
        'is_active',
        'is_general',
        'status',
        'owner_confirmation_status',
        'owner_confirmed_at',
        'owner_confirmed_by',
        'owner_confirmation_channel',
        'owner_confirmation_summary',
    ];

    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
            'owner_confirmed_at' => 'datetime',
            'is_active' => 'boolean',
            'is_general' => 'boolean',
        ];
    }

    public function announcement(): BelongsTo
    {
        return $this->belongsTo(
            AdoptionAnnouncement::class,
            'adoption_announcement_id'
        );
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(User::class, 'member_id');
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(
            AdoptionApplication::class,
            'adoption_application_id'
        );
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function adopter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'adopter_id');
    }

    public function assignedStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_staff_id');
    }

    public function ownerConfirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_confirmed_by');
    }

    public function latestMessage()
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    public function lastSender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'last_message_by');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function internalNotes(): HasMany
    {
        return $this->hasMany(ConversationInternalNote::class);
    }

    public function reads(): HasMany
    {
        return $this->hasMany(ConversationRead::class);
    }

    public function unreadCountFor(User $user): int
    {
        $lastRead = $this->reads()
            ->where('user_id', $user->id)
            ->value('last_read_at');

        $query = $this->messages()->where('sender_id', '!=', $user->id);

        if ($lastRead) {
            $query->where('created_at', '>', $lastRead);
        }

        return $query->count();
    }

    public function getStatusLabelAttribute(): string
    {
        $status = $this->status ?? self::STATUS_NEW_QUESTION;

        if (in_array($status, [self::STATUS_WAITING_OWNER, self::STATUS_WAITING_MEMBER], true)) {
            $status = self::STATUS_WAITING_RESPONSE;
        }

        return self::STATUSES[$status] ?? 'Pertanyaan Baru';
    }

    /**
     * Identitas tampilan pengirim pesan secara otomatis berdasarkan role.
     */
    public static function resolveSenderDisplayName(?User $sender): string
    {
        if (!$sender) {
            return 'Pengguna';
        }

        if ($sender->hasRole('Super Admin')) {
            return 'Super Admin AnimalFriends';
        }

        if ($sender->hasRole('Petugas')) {
            return 'Petugas AnimalFriends';
        }

        return $sender->name;
    }

    /**
     * Mengambil pesan balasan terakhir dari tim (Super Admin atau Petugas) dari relasi messages yang sudah dimuat.
     */
    public function getLastStaffMessageAttribute(): ?Message
    {
        $messages = $this->relationLoaded('messages')
            ? $this->messages
            : $this->messages()->with('sender.roles')->get();

        return $messages
            ->sortByDesc('id')
            ->first(fn (Message $m) => $m->sender && $m->sender->hasAnyRole(['Super Admin', 'Petugas']));
    }

    public function getOwnerConfirmationStatusLabelAttribute(): string
    {
        return self::OWNER_CONFIRMATION_STATUSES[$this->owner_confirmation_status ?? self::OWNER_CONFIRMATION_NOT_CONTACTED]
            ?? 'Belum Dihubungi';
    }
}
