<?php

<<<<<<< HEAD
/**
 * Model: Buddy (Module M1-4)
 *
 * What this file does:
 * Represents a trusted carpool buddy stored in the `buddies` table.
 *
 * Why it exists:
 * Stores trusted peers (name, phone, pickup area, trusted flag) so users can
 * organize their carpool contacts and invite them into Carpool Squads.
 *
 * How it connects with other modules:
 * - Optionally belongs to `User` (`user_id`).
 * - Can appear in `SquadMember` records when invited to a `CarpoolSquad`.
 * - Managed by `CarpoolSquadService` and `BuddyController`.
 */

=======
>>>>>>> origin/main
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Buddy extends Model
{
    protected $fillable = [
        'user_id',
<<<<<<< HEAD
        'name',
        'phone',
        'pickup_area',
=======
        'buddy_user_id',
        'name',
        'phone',
        'pickup_area',
        'neighborhood_building',
>>>>>>> origin/main
        'is_trusted',
    ];

    protected function casts(): array
    {
        return [
            'is_trusted' => 'boolean',
        ];
    }

<<<<<<< HEAD
    // User who saved this buddy
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Squad memberships associated with this buddy
    public function squadMemberships(): HasMany
    {
        return $this->hasMany(SquadMember::class);
=======
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function buddyUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buddy_user_id');
    }

    public function squadMemberships(): HasMany
    {
        return $this->hasMany(SquadMember::class, 'buddy_id');
>>>>>>> origin/main
    }
}
