<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class AdoptionAnnouncement extends Model
{
    use SoftDeletes;

    /**
     * Jumlah hari sebelum batas waktu untuk pengingat H-5 (Member, Petugas, Super Admin).
     */
    public const REMINDER_DAYS_BEFORE_DEADLINE = 5;

    /**
     * Tingkat urgensi yang mendapat pengingat deadline harian (H-5 s.d. H-0).
     * Pengumuman dengan urgensi 'normal' tidak dikirimi pengingat.
     */
    public const REMINDER_URGENCY_LEVELS = ['urgent', 'very_urgent'];

    protected $fillable = [
        'animal_id',
        'title',
        'slug',
        'story',
        'adoption_reason',
        'adoption_requirements',
        'urgency_level',
        'province',
        'city',
        'district',
        'review_status',
        'publication_status',
        'published_at',
        'expires_at',
        'initial_expires_at',
        'h5_notified_at',
        'h5_notified_deadline',
        'expired_notified_at',
        'expired_notified_deadline',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'expires_at' => 'datetime',
            'initial_expires_at' => 'datetime',
            'h5_notified_at' => 'datetime',
            'h5_notified_deadline' => 'datetime',
            'expired_notified_at' => 'datetime',
            'expired_notified_deadline' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $announcement) {
            if (empty($announcement->initial_expires_at)) {
                $announcement->initial_expires_at = $announcement->exists
                    ? ($announcement->getOriginal('expires_at') ?? $announcement->expires_at)
                    : $announcement->expires_at;
            }

            if ($announcement->expires_at) {
                $announcement->urgency_level = static::calculateUrgencyStatus($announcement->expires_at);
            } elseif (empty($announcement->urgency_level)) {
                $announcement->urgency_level = 'normal';
            }
        });
    }

    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(AnnouncementReview::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(AdoptionApplication::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(AdoptionFavorite::class);
    }

    public function changeHistories(): HasMany
    {
        return $this->hasMany(AnnouncementChangeHistory::class);
    }

    public function isDeadlineOverdue(): bool
    {
        return $this->deadlineStatus() === 'expired'
            && $this->publication_status !== 'adopted';
    }

    /**
     * Normalisasi tanggal deadline ke zona waktu WIB (Asia/Jakarta).
     * Jika waktu tersimpan 00:00:00 (hanya tanggal), batas akhir adalah 23:59:59 WIB di hari tersebut.
     */
    public function deadlineAtWib(): ?Carbon
    {
        if (!$this->expires_at) {
            return null;
        }

        $wib = $this->expires_at->copy()->timezone('Asia/Jakarta');

        if ($wib->format('H:i:s') === '00:00:00') {
            $wib->endOfDay();
        }

        return $wib;
    }

    /**
     * Normalisasi tanggal deadline awal dari Member ke zona waktu WIB (Asia/Jakarta).
     */
    public function initialDeadlineAtWib(): ?Carbon
    {
        $date = $this->initial_expires_at ?? $this->expires_at;
        if (!$date) {
            return null;
        }
        $wib = Carbon::parse($date)->copy()->timezone('Asia/Jakarta');
        if ($wib->format('H:i:s') === '00:00:00') {
            $wib->endOfDay();
        }
        return $wib;
    }

    /**
     * Cek apakah deadline berlaku sudah berbeda dari deadline awal Member.
     */
    public function hasExtendedDeadline(): bool
    {
        $initial = $this->initialDeadlineAtWib();
        $current = $this->deadlineAtWib();
        if (!$initial || !$current) {
            return false;
        }
        return $initial->format('Y-m-d H:i') !== $current->format('Y-m-d H:i');
    }

    /**
     * Sisa hari kalender menuju deadline berdasarkan waktu WIB (negatif jika sudah lewat).
     */
    public function daysUntilDeadlineWib(): ?int
    {
        $deadline = $this->deadlineAtWib();

        if (!$deadline) {
            return null;
        }

        $nowWib = Carbon::now('Asia/Jakarta');

        if ($nowWib->greaterThan($deadline)) {
            return -1;
        }

        return (int) $nowWib->copy()->startOfDay()->diffInDays($deadline->copy()->startOfDay(), false);
    }

    /**
     * Hitung status urgensi otomatis dari tanggal deadline berdasarkan zona waktu Asia/Jakarta.
     * > 21 hari => normal | 15..21 hari => urgent | 0..14 hari => very_urgent | < 0 => expired
     */
    public static function calculateUrgencyStatus($expiresAt): string
    {
        if (!$expiresAt) {
            return 'normal';
        }

        $wib = Carbon::parse($expiresAt)->copy()->timezone('Asia/Jakarta');
        if ($wib->format('H:i:s') === '00:00:00') {
            $wib->endOfDay();
        }

        $nowWib = Carbon::now('Asia/Jakarta');
        if ($nowWib->greaterThan($wib)) {
            return 'expired';
        }

        $days = (int) $nowWib->copy()->startOfDay()->diffInDays($wib->copy()->startOfDay(), false);

        if ($days <= 14) {
            return 'very_urgent';
        }

        if ($days <= 21) {
            return 'urgent';
        }

        return 'normal';
    }

    /**
     * Status urgensi live berdasarkan expires_at di zona waktu Asia/Jakarta.
     */
    public function computedUrgencyStatus(): string
    {
        return static::calculateUrgencyStatus($this->expires_at);
    }

    /**
     * Label status urgensi Bahasa Indonesia.
     */
    public function computedUrgencyLabel(): string
    {
        return match ($this->computedUrgencyStatus()) {
            'expired' => 'Terlewati',
            'very_urgent' => 'Sangat Mendesak',
            'urgent' => 'Mendesak',
            default => 'Normal',
        };
    }

    /**
     * Sisa hari kalender menuju deadline (WIB), selalu >= 0 (0 pada H-0 dan Terlewati).
     */
    public function remainingDaysClampedWib(): ?int
    {
        $days = $this->daysUntilDeadlineWib();

        return $days === null ? null : max(0, $days);
    }

    /**
     * Status kedekatan deadline: none | expired | urgent (<=3 hari) | warning (<=5 hari / H-5) | safe (>5 hari).
     */
    public function deadlineStatus(): string
    {
        $days = $this->daysUntilDeadlineWib();

        if ($days === null) {
            return 'none';
        }

        if ($days < 0) {
            return 'expired';
        }

        if ($days <= 3) {
            return 'urgent';
        }

        if ($days <= self::REMINDER_DAYS_BEFORE_DEADLINE) {
            return 'warning';
        }

        return 'safe';
    }

    /**
     * Siap dipakai oleh scheduler notifikasi H-5 untuk Member, Petugas, dan Super Admin.
     */
    public function isEnteringH5ReminderWindow(): bool
    {
        $days = $this->daysUntilDeadlineWib();

        return $days !== null
            && $days >= 0
            && $days <= self::REMINDER_DAYS_BEFORE_DEADLINE;
    }

    /**
     * Mengecek apakah pengumuman layak dikirimi notifikasi pengingat hari ini.
     *
     * Pengingat dikirim SETIAP HARI (WIB) sejak H-5 sampai H-0 sehingga label "H-N"
     * pada notifikasi selalu sesuai dengan hari pengirimannya. Pengaman anti-duplikat:
     * tidak dikirim lagi jika deadline masih sama DAN sudah diingatkan hari ini.
     * Jika deadline diperpanjang/diubah, pengingat dihitung ulang dan boleh dikirim lagi.
     */
    public function needsH5NotificationWib(): bool
    {
        if ($this->review_status !== 'approved' || $this->publication_status !== 'published') {
            return false;
        }

        if (!$this->isEnteringH5ReminderWindow()) {
            return false;
        }

        // Jangan kirim jika sudah ada serah terima yang selesai
        $hasCompletedHandover = $this->applications()
            ->whereHas('handover', fn ($q) => $q->where('status', 'completed'))
            ->exists();
        if ($hasCompletedHandover) {
            return false;
        }

        $deadlineWib = $this->deadlineAtWib();
        if (!$deadlineWib) {
            return false;
        }

        $sameDeadline = $this->h5_notified_deadline
            && $this->h5_notified_deadline->equalTo($deadlineWib);

        $notifiedToday = $this->h5_notified_at
            && $this->h5_notified_at->copy()->timezone('Asia/Jakarta')->toDateString()
                === Carbon::now('Asia/Jakarta')->toDateString();

        if ($sameDeadline && $notifiedToday) {
            return false;
        }

        return true;
    }

    /**
     * Mengecek apakah pengumuman layak dikirimi notifikasi "Terlewati" untuk periode deadline saat ini.
     */
    public function needsExpiredNotificationWib(): bool
    {
        if ($this->review_status !== 'approved' || $this->publication_status !== 'published') {
            return false;
        }

        if ($this->computedUrgencyStatus() !== 'expired') {
            return false;
        }

        $hasCompletedHandover = $this->applications()
            ->whereHas('handover', fn ($q) => $q->where('status', 'completed'))
            ->exists();
        if ($hasCompletedHandover) {
            return false;
        }

        $deadlineWib = $this->deadlineAtWib();
        if (!$deadlineWib) {
            return false;
        }

        if ($this->expired_notified_deadline && $this->expired_notified_deadline->equalTo($deadlineWib)) {
            return false;
        }

        return true;
    }

    /**
     * Scope query pengumuman aktif yang mendekati deadline (default H-5) untuk pemantauan & koordinasi mitra.
     */
    public function scopeApproachingDeadline(Builder $query, int $days = self::REMINDER_DAYS_BEFORE_DEADLINE): Builder
    {
        $nowWib = Carbon::now('Asia/Jakarta');
        $limitWib = $nowWib->copy()->addDays($days)->endOfDay();

        return $query
            ->where('review_status', 'approved')
            ->where('publication_status', 'published')
            ->whereNotNull('expires_at')
            ->whereBetween('expires_at', [$nowWib->copy()->startOfDay(), $limitWib]);
    }

    /**
     * Scope filter tingkat urgensi berdasarkan perhitungan deadline live (WIB / Asia/Jakarta).
     */
    public function scopeFilterUrgency(Builder $query, ?string $urgency): Builder
    {
        if (empty($urgency) || $urgency === 'all') {
            return $query;
        }

        $nowWib = Carbon::now('Asia/Jakarta');
        $appTz = config('app.timezone', 'UTC');
        $todayStart = $nowWib->copy()->startOfDay()->timezone($appTz);
        $day14End = $nowWib->copy()->addDays(14)->endOfDay()->timezone($appTz);
        $day15Start = $nowWib->copy()->addDays(15)->startOfDay()->timezone($appTz);
        $day21End = $nowWib->copy()->addDays(21)->endOfDay()->timezone($appTz);

        return match ($urgency) {
            'expired' => $query->whereNotNull('expires_at')->where('expires_at', '<', $todayStart),
            'very_urgent' => $query->whereNotNull('expires_at')->whereBetween('expires_at', [$todayStart, $day14End]),
            'urgent' => $query->whereNotNull('expires_at')->whereBetween('expires_at', [$day15Start, $day21End]),
            'urgent_all' => $query->whereNotNull('expires_at')->whereBetween('expires_at', [$todayStart, $day21End]),
            'normal' => $query->where(function (Builder $q) use ($day21End) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', $day21End);
            }),
            default => $query,
        };
    }
}