<?php

<<<<<<< HEAD
/**
 * Model: CommuteSchedule (Module M1-4)
 *
 * What this file does:
 * Represents a shared commuting schedule entry in `commute_schedules`.
 *
 * Why it exists:
 * Allows Carpool Squad members to publish and share their weekly departure and
 * return schedules with their squad.
 *
 * How it connects with other modules:
 * - Belongs to `CarpoolSquad` (`squad_id`).
 * - Optionally belongs to `User` (`user_id`) who posted the schedule.
 */

=======
>>>>>>> origin/main
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommuteSchedule extends Model
{
    protected $fillable = [
        'squad_id',
        'user_id',
        'day_of_week',
        'departure_time',
        'return_time',
        'pickup_point',
        'destination',
        'notes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function squad(): BelongsTo
    {
        return $this->belongsTo(CarpoolSquad::class, 'squad_id');
    }

    public function user(): BelongsTo
    {
<<<<<<< HEAD
        return $this->belongsTo(User::class);
=======
        return $this->belongsTo(User::class, 'user_id');
>>>>>>> origin/main
    }
}
