<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class SystemNotification extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'is_read',
        'event_key',
        'dedupe_key',
        'is_important',
        'read_at',
        'expires_at',
        'cleared_at',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'is_important' => 'boolean',
            'read_at' => 'datetime',
            'expires_at' => 'datetime',
            'cleared_at' => 'datetime',
        ];
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->whereNull('cleared_at')
            ->where(fn (Builder $visible) => $visible->whereNull('expires_at')->orWhere('expires_at', '>', now()));
    }

    public static function notify(int $userId, string $title, string $message, string $type = 'info'): self
    {
        return self::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'expires_at' => now()->addDays(config('rides.notification_expiry_days', 7)),
        ]);
    }

    public static function notifyOnce(
        int $userId,
        string $title,
        string $message,
        string $eventKey,
        string $dedupeKey,
        string $type = 'info',
        bool $important = false
    ): self {
        $expiryDays = $important
            ? config('rides.important_notification_expiry_days', 30)
            : config('rides.notification_expiry_days', 7);

        return self::firstOrCreate(
            ['dedupe_key' => $dedupeKey],
            [
                'user_id' => $userId,
                'title' => $title,
                'message' => $message,
                'event_key' => $eventKey,
                'type' => $type,
                'is_important' => $important,
                'expires_at' => now()->addDays($expiryDays),
            ]
        );
    }
}
