<?php

/**
 * Model: CarpoolSquad (Module M1-4)
 *
 * What this file does:
 * Represents a carpool squad group in the `carpool_squads` table.
 *
 * Why it exists:
 * Lets BRACU commuters group trusted buddies into a named squad for a shared
 * pickup area and destination.
 *
 * How it connects with other modules:
 * - Belongs to `User` (`creator_id`).
 * - Has many `SquadMember` records (invited/accepted/removed members).
 * - Has many `CommuteSchedule` records (shared weekly schedules).
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CarpoolSquad extends Model
{
    protected $fillable = [
        'creator_id',
        'name',
        'pickup_area',
        'destination',
        'description',
    ];

    // User who created the squad
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    // All members (including pending invites) in this squad
    public function members(): HasMany
    {
        return $this->hasMany(SquadMember::class, 'squad_id');
    }

    // Shared commuting schedules belonging to this squad
    public function schedules(): HasMany
    {
        return $this->hasMany(CommuteSchedule::class, 'squad_id');
    }
}
