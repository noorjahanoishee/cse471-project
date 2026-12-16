<?php

<<<<<<< HEAD
/**
 * Model: SquadMember (Module M1-4)
 *
 * What this file does:
 * Represents a member or pending invitation inside `squad_members`.
 *
 * Why it exists:
 * Tracks who was invited to a Carpool Squad (either a `Buddy` or a `User`), their
 * role (`leader` / `member`), and status (`invited` / `accepted` / `removed`).
 *
 * How it connects with other modules:
 * - Belongs to `CarpoolSquad`.
 * - Optionally belongs to `Buddy` (`buddy_id`) and/or `User` (`user_id`).
 */

=======
>>>>>>> origin/main
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SquadMember extends Model
{
    protected $fillable = [
        'squad_id',
        'buddy_id',
        'user_id',
        'member_name',
        'member_phone',
        'role',
        'status',
        'invited_at',
    ];

    protected function casts(): array
    {
        return [
            'invited_at' => 'datetime',
        ];
    }

    public function squad(): BelongsTo
    {
        return $this->belongsTo(CarpoolSquad::class, 'squad_id');
    }

    public function buddy(): BelongsTo
    {
<<<<<<< HEAD
        return $this->belongsTo(Buddy::class);
=======
        return $this->belongsTo(Buddy::class, 'buddy_id');
>>>>>>> origin/main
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
