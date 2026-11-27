<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatSetting extends Model
{
    protected $fillable = [
        'is_enabled',
        'allow_attachments',
        'max_attachment_kb',
        'polling_interval_seconds',
        'welcome_banner_text',
    ];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'allow_attachments' => 'boolean',
            'max_attachment_kb' => 'integer',
            'polling_interval_seconds' => 'integer',
        ];
    }

    public static function current(): self
    {
        return static::first() ?? static::create([
            'is_enabled' => true,
            'allow_attachments' => true,
            'max_attachment_kb' => 3072,
            'polling_interval_seconds' => 4,
            'welcome_banner_text' => 'Diskusikan kesehatan, vaksinasi, lokasi, dan jadwal pertemuan adopsi satwa secara aman melalui Chat Internal AnimalFriends.',
        ]);
    }
}
