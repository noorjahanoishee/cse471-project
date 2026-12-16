<?php

namespace App\Models;

<<<<<<< HEAD
use Illuminate\Database\Eloquent\Model;

class SystemNotification extends Model
{
=======
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SystemNotification extends Model
{
    public const CATEGORIES = [
        'request' => 'New Request',
        'acceptance' => 'Accepted',
        'decline' => 'Declined',
        'cancellation' => 'Cancelled',
        'ride_change' => 'Ride Change',
        'departure_reminder' => 'Departure Reminder',
        'safety' => 'Safety Alert',
        'admin_action' => 'Admin Action',
        'general' => 'General',
    ];

>>>>>>> origin/main
    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
<<<<<<< HEAD
        'is_read',
=======
        'category',
        'ride_id',
        'is_read',
        'is_disappearing',
        'auto_dismiss_seconds',
        'expires_at',
        'dismissed_at',
>>>>>>> origin/main
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
<<<<<<< HEAD
        ];
    }

    public static function notify(int $userId, string $title, string $message, string $type = 'info'): self
    {
=======
            'is_disappearing' => 'boolean',
            'auto_dismiss_seconds' => 'integer',
            'expires_at' => 'datetime',
            'dismissed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ride(): BelongsTo
    {
        return $this->belongsTo(Ride::class);
    }

    /**
     * Notifications that have not expired yet.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->whereNull('expires_at')
                ->orWhere('expires_at', '>', now());
        });
    }

    /**
     * Active unread disappearing notifications waiting to display as auto-dismissing toasts.
     */
    public function scopePendingToasts(Builder $query): Builder
    {
        return $query->active()
            ->where('is_disappearing', true)
            ->where('is_read', false)
            ->whereNull('dismissed_at');
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst(str_replace('_', ' ', $this->category ?? 'general'));
    }

    public static function notify(
        int $userId,
        string $title,
        string $message,
        string $type = 'info',
        string $category = 'general',
        ?int $rideId = null,
        bool $isDisappearing = true,
        int $autoDismissSeconds = 6,
        ?int $ttlMinutes = 1440
    ): self {
>>>>>>> origin/main
        return self::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
<<<<<<< HEAD
=======
            'category' => $category,
            'ride_id' => $rideId,
            'is_read' => false,
            'is_disappearing' => $isDisappearing,
            'auto_dismiss_seconds' => max(3, min(30, $autoDismissSeconds)),
            'expires_at' => $ttlMinutes !== null ? now()->addMinutes($ttlMinutes) : null,
>>>>>>> origin/main
        ]);
    }
}
