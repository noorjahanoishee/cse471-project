<?php

/**
 * Service: CarpoolSquadService (Module M1-4)
 *
 * What this file does:
 * Handles business logic for trusted buddies, carpool squads, member invitations
 * and removals, and shared commuting schedules.
 *
 * Why it exists:
 * Separates squad and buddy management rules from `BuddyController` and
 * `CarpoolSquadController`, keeping controllers lightweight and easy to explain.
 *
 * How it connects with other modules:
 * - Called by `BuddyController` and `CarpoolSquadController` (M1-4).
 * - Uses `Buddy`, `CarpoolSquad`, `SquadMember`, and `CommuteSchedule` models.
 */

namespace App\Services;

use App\Models\Buddy;
use App\Models\CarpoolSquad;
use App\Models\CommuteSchedule;
use App\Models\SquadMember;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use InvalidArgumentException;

class CarpoolSquadService
{
    // ==================== Trusted Buddy Operations ====================

    public function getAllBuddies(?int $userId = null): Collection
    {
        $query = Buddy::query()->orderByDesc('created_at');

        if ($userId !== null) {
            $query->where('user_id', $userId);
        }

        return $query->get();
    }

    public function createBuddy(array $data): Buddy
    {
        return Buddy::create([
            'user_id'     => $data['user_id'] ?? null,
            'name'        => $data['name'],
            'phone'       => $data['phone'],
            'pickup_area' => $data['pickup_area'],
            'is_trusted'  => $data['is_trusted'] ?? true,
        ]);
    }

    public function updateBuddy(Buddy $buddy, array $data): Buddy
    {
        $buddy->update([
            'name'        => $data['name'],
            'phone'       => $data['phone'],
            'pickup_area' => $data['pickup_area'],
            'is_trusted'  => $data['is_trusted'] ?? $buddy->is_trusted,
        ]);

        return $buddy->fresh();
    }

    public function deleteBuddy(Buddy $buddy): void
    {
        $buddy->delete();
    }

    // ==================== Carpool Squad Operations ====================

    public function getAllSquads(?int $creatorId = null): Collection
    {
        $query = CarpoolSquad::with([
            'members' => fn ($q) => $q->where('status', '!=', 'removed'),
            'schedules' => fn ($q) => $q->where('is_active', true),
        ])->orderByDesc('created_at');

        if ($creatorId !== null) {
            $query->where('creator_id', $creatorId);
        }

        return $query->get();
    }

    public function createSquad(array $data): CarpoolSquad
    {
        $creatorId = $data['creator_id'] ?? 1;
        $creator = User::find($creatorId);

        $squad = CarpoolSquad::create([
            'creator_id'  => $creatorId,
            'name'        => $data['name'],
            'pickup_area' => $data['pickup_area'],
            'destination' => $data['destination'],
            'description' => $data['description'] ?? null,
        ]);

        // Automatically add the creator as the squad leader
        SquadMember::create([
            'squad_id'     => $squad->id,
            'user_id'      => $creatorId,
            'member_name'  => $creator?->name ?? 'Squad Creator',
            'member_phone' => null,
            'role'         => 'leader',
            'status'       => 'accepted',
            'invited_at'   => now(),
        ]);

        return $squad->load(['members', 'schedules']);
    }

    public function updateSquad(CarpoolSquad $squad, array $data): CarpoolSquad
    {
        $squad->update([
            'name'        => $data['name'],
            'pickup_area' => $data['pickup_area'],
            'destination' => $data['destination'],
            'description' => $data['description'] ?? $squad->description,
        ]);

        return $squad->fresh(['members', 'schedules']);
    }

    public function deleteSquad(CarpoolSquad $squad): void
    {
        $squad->delete();
    }

    // ==================== Squad Member Invite / Remove ====================

    public function inviteMember(CarpoolSquad $squad, array $data): SquadMember
    {
        $memberName = $data['member_name'] ?? null;
        $memberPhone = $data['member_phone'] ?? null;

        if (!empty($data['buddy_id'])) {
            $buddy = Buddy::findOrFail($data['buddy_id']);
            $memberName = $buddy->name;
            $memberPhone = $buddy->phone;

            $alreadyActive = SquadMember::where('squad_id', $squad->id)
                ->where('buddy_id', $buddy->id)
                ->where('status', '!=', 'removed')
                ->exists();

            if ($alreadyActive) {
                throw new InvalidArgumentException('This buddy is already invited or in the squad.');
            }
        } elseif (!empty($data['user_id'])) {
            $user = User::findOrFail($data['user_id']);
            $memberName = $memberName ?? $user->name;

            $alreadyActive = SquadMember::where('squad_id', $squad->id)
                ->where('user_id', $user->id)
                ->where('status', '!=', 'removed')
                ->exists();

            if ($alreadyActive) {
                throw new InvalidArgumentException('This user is already invited or in the squad.');
            }
        }

        return SquadMember::create([
            'squad_id'     => $squad->id,
            'buddy_id'     => $data['buddy_id'] ?? null,
            'user_id'      => $data['user_id'] ?? null,
            'member_name'  => $memberName ?? 'Invited Member',
            'member_phone' => $memberPhone,
            'role'         => $data['role'] ?? 'member',
            'status'       => 'invited',
            'invited_at'   => now(),
        ]);
    }

    public function acceptInvite(CarpoolSquad $squad, SquadMember $member): SquadMember
    {
        if ($member->squad_id !== $squad->id) {
            throw new InvalidArgumentException('Member does not belong to this squad.');
        }

        $member->update(['status' => 'accepted']);

        return $member->fresh();
    }

    public function removeMember(CarpoolSquad $squad, SquadMember $member): void
    {
        if ($member->squad_id !== $squad->id) {
            throw new InvalidArgumentException('Member does not belong to this squad.');
        }

        $member->update(['status' => 'removed']);
    }

    // ==================== Shared Commuting Schedules ====================

    public function shareSchedule(CarpoolSquad $squad, array $data): CommuteSchedule
    {
        return CommuteSchedule::create([
            'squad_id'       => $squad->id,
            'user_id'        => $data['user_id'] ?? 1,
            'day_of_week'    => $data['day_of_week'],
            'departure_time' => $data['departure_time'],
            'return_time'    => $data['return_time'] ?? null,
            'pickup_point'   => $data['pickup_point'],
            'destination'    => $data['destination'],
            'notes'          => $data['notes'] ?? null,
            'is_active'      => true,
        ]);
    }

    public function getSquadSchedules(CarpoolSquad $squad): Collection
    {
        return $squad->schedules()
            ->where('is_active', true)
            ->orderBy('departure_time')
            ->get();
    }

    public function deleteSchedule(CarpoolSquad $squad, CommuteSchedule $schedule): void
    {
        if ($schedule->squad_id !== $squad->id) {
            throw new InvalidArgumentException('Schedule does not belong to this squad.');
        }

        $schedule->delete();
    }
}
