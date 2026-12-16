<?php

<<<<<<< HEAD
=======
/**
 * Controller: CarpoolSquadController (Module 1 Feature 4)
 *
 * Manages private Carpool Squads, invitations, member approvals/removals,
 * and shared commuting schedules.
 */

>>>>>>> origin/main
namespace App\Http\Controllers;

use App\Http\Requests\CarpoolSquadRequest;
use App\Http\Requests\CommuteScheduleRequest;
use App\Http\Requests\SquadMemberInviteRequest;
use App\Models\CarpoolSquad;
use App\Models\CommuteSchedule;
use App\Models\SquadMember;
use App\Services\CarpoolSquadService;
<<<<<<< HEAD
use Illuminate\Http\JsonResponse;
=======
>>>>>>> origin/main
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

class CarpoolSquadController extends Controller
{
    public function __construct(
        private readonly CarpoolSquadService $squadService
<<<<<<< HEAD
    ) {}

    // ==================== Web Blade Methods (M1-4 UI) ====================
=======
    ) {
    }
>>>>>>> origin/main

    public function webStore(CarpoolSquadRequest $request): RedirectResponse
    {
        $data = $request->validated();
<<<<<<< HEAD
        $data['creator_id'] = $request->user()?->id ?? ($data['creator_id'] ?? 1);

        $this->squadService->createSquad($data);

        return redirect()->route('buddies.index')->with('success', 'Carpool squad created successfully!');
    }

    public function webDestroy(int $id): RedirectResponse
    {
        $squad = CarpoolSquad::findOrFail($id);
        $this->squadService->deleteSquad($squad);

        return redirect()->route('buddies.index')->with('success', 'Carpool squad deleted successfully!');
=======
        $data['creator_id'] = $request->user()->id;

        $this->squadService->createSquad($data);

        return redirect()->route('buddies.index')->with('success', 'Private Carpool Squad created!');
    }

    public function webDestroy(Request $request, int $id): RedirectResponse
    {
        $squad = CarpoolSquad::findOrFail($id);
        if ($squad->creator_id !== $request->user()->id && !$request->user()->isAdmin()) {
            abort(403, 'Only the squad creator can delete this squad.');
        }

        $this->squadService->deleteSquad($squad);

        return redirect()->route('buddies.index')->with('success', 'Carpool squad deleted.');
>>>>>>> origin/main
    }

    public function webInvite(SquadMemberInviteRequest $request, int $id): RedirectResponse
    {
        $squad = CarpoolSquad::findOrFail($id);
<<<<<<< HEAD

        try {
            $this->squadService->inviteMember($squad, $request->validated());
            return redirect()->route('buddies.index')->with('success', 'Member invited to squad!');
        } catch (InvalidArgumentException $e) {
            return redirect()->route('buddies.index')->with('error', $e->getMessage());
        }
    }

    public function webAcceptInvite(int $squadId, int $memberId): RedirectResponse
=======
        $this->authorizeSquadParticipant($request, $squad);

        try {
            $this->squadService->inviteMember($squad, $request->validated());
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('buddies.index')->with('success', 'Peer invited to the carpool squad!');
    }

    public function webAcceptInvite(Request $request, int $squadId, int $memberId): RedirectResponse
>>>>>>> origin/main
    {
        $squad = CarpoolSquad::findOrFail($squadId);
        $member = SquadMember::findOrFail($memberId);

<<<<<<< HEAD
        try {
            $this->squadService->acceptInvite($squad, $member);
            return redirect()->route('buddies.index')->with('success', 'Squad invitation accepted!');
        } catch (InvalidArgumentException $e) {
            return redirect()->route('buddies.index')->with('error', $e->getMessage());
        }
    }

    public function webRemoveMember(int $squadId, int $memberId): RedirectResponse
=======
        if (
            $squad->creator_id !== $request->user()->id
            && $member->user_id !== $request->user()->id
        ) {
            abort(403, 'You do not have permission to accept this invitation.');
        }

        try {
            $this->squadService->acceptInvite($squad, $member);
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('buddies.index')->with('success', 'Squad invitation accepted!');
    }

    public function webRemoveMember(Request $request, int $squadId, int $memberId): RedirectResponse
>>>>>>> origin/main
    {
        $squad = CarpoolSquad::findOrFail($squadId);
        $member = SquadMember::findOrFail($memberId);

<<<<<<< HEAD
        try {
            $this->squadService->removeMember($squad, $member);
            return redirect()->route('buddies.index')->with('success', 'Member removed from squad!');
        } catch (InvalidArgumentException $e) {
            return redirect()->route('buddies.index')->with('error', $e->getMessage());
        }
=======
        if (
            $squad->creator_id !== $request->user()->id
            && $member->user_id !== $request->user()->id
        ) {
            abort(403, 'Only the squad leader or the member themselves can remove this membership.');
        }

        try {
            $this->squadService->removeMember($squad, $member);
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('buddies.index')->with('success', 'Member removed from the squad.');
>>>>>>> origin/main
    }

    public function webShareSchedule(CommuteScheduleRequest $request, int $id): RedirectResponse
    {
        $squad = CarpoolSquad::findOrFail($id);
<<<<<<< HEAD
        $data = $request->validated();
        $data['user_id'] = $request->user()?->id ?? ($data['user_id'] ?? 1);
=======
        $this->authorizeSquadParticipant($request, $squad);

        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
>>>>>>> origin/main

        $this->squadService->shareSchedule($squad, $data);

        return redirect()->route('buddies.index')->with('success', 'Commuting schedule shared with squad!');
    }

<<<<<<< HEAD
    public function webDeleteSchedule(int $squadId, int $scheduleId): RedirectResponse
=======
    public function webDeleteSchedule(Request $request, int $squadId, int $scheduleId): RedirectResponse
>>>>>>> origin/main
    {
        $squad = CarpoolSquad::findOrFail($squadId);
        $schedule = CommuteSchedule::findOrFail($scheduleId);

<<<<<<< HEAD
        try {
            $this->squadService->deleteSchedule($squad, $schedule);
            return redirect()->route('buddies.index')->with('success', 'Commuting schedule deleted!');
        } catch (InvalidArgumentException $e) {
            return redirect()->route('buddies.index')->with('error', $e->getMessage());
        }
    }

    // ==================== REST API Methods ====================

    public function index(Request $request): JsonResponse
    {
        $creatorId = $request->query('creator_id');
        $squads = $this->squadService->getAllSquads($creatorId !== null ? (int) $creatorId : null);

        return response()->json([
            'success' => true,
            'message' => 'Carpool squads retrieved successfully.',
            'data'    => $squads,
        ]);
    }

    public function store(CarpoolSquadRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['creator_id'] = $request->user()?->id ?? ($data['creator_id'] ?? 1);

        $squad = $this->squadService->createSquad($data);

        return response()->json([
            'success' => true,
            'message' => 'Carpool squad created successfully.',
            'data'    => $squad,
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $squad = CarpoolSquad::with([
            'members' => fn ($q) => $q->where('status', '!=', 'removed'),
            'schedules' => fn ($q) => $q->where('is_active', true),
        ])->find($id);

        if (!$squad) {
            return response()->json(['success' => false, 'message' => 'Carpool squad not found.'], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Carpool squad retrieved successfully.',
            'data'    => $squad,
        ]);
    }

    public function update(CarpoolSquadRequest $request, int $id): JsonResponse
    {
        $squad = CarpoolSquad::find($id);

        if (!$squad) {
            return response()->json(['success' => false, 'message' => 'Carpool squad not found.'], 404);
        }

        $updated = $this->squadService->updateSquad($squad, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Carpool squad updated successfully.',
            'data'    => $updated,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $squad = CarpoolSquad::find($id);

        if (!$squad) {
            return response()->json(['success' => false, 'message' => 'Carpool squad not found.'], 404);
        }

        $this->squadService->deleteSquad($squad);

        return response()->json(['success' => true, 'message' => 'Carpool squad deleted successfully.']);
    }

    public function inviteMember(SquadMemberInviteRequest $request, int $id): JsonResponse
    {
        $squad = CarpoolSquad::find($id);

        if (!$squad) {
            return response()->json(['success' => false, 'message' => 'Carpool squad not found.'], 404);
        }

        try {
            $member = $this->squadService->inviteMember($squad, $request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Member invited to squad successfully.',
                'data'    => $member,
            ], 201);
        } catch (InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function acceptInvite(int $squadId, int $memberId): JsonResponse
    {
        $squad = CarpoolSquad::find($squadId);
        $member = SquadMember::find($memberId);

        if (!$squad || !$member) {
            return response()->json(['success' => false, 'message' => 'Squad or member not found.'], 404);
        }

        try {
            $updated = $this->squadService->acceptInvite($squad, $member);

            return response()->json([
                'success' => true,
                'message' => 'Squad invitation accepted.',
                'data'    => $updated,
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function removeMember(int $squadId, int $memberId): JsonResponse
    {
        $squad = CarpoolSquad::find($squadId);
        $member = SquadMember::find($memberId);

        if (!$squad || !$member) {
            return response()->json(['success' => false, 'message' => 'Squad or member not found.'], 404);
        }

        try {
            $this->squadService->removeMember($squad, $member);
            return response()->json(['success' => true, 'message' => 'Member removed from squad successfully.']);
        } catch (InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function schedules(int $id): JsonResponse
    {
        $squad = CarpoolSquad::find($id);

        if (!$squad) {
            return response()->json(['success' => false, 'message' => 'Carpool squad not found.'], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Commute schedules retrieved successfully.',
            'data'    => $this->squadService->getSquadSchedules($squad),
        ]);
    }

    public function shareSchedule(CommuteScheduleRequest $request, int $id): JsonResponse
    {
        $squad = CarpoolSquad::find($id);

        if (!$squad) {
            return response()->json(['success' => false, 'message' => 'Carpool squad not found.'], 404);
        }

        $data = $request->validated();
        $data['user_id'] = $request->user()?->id ?? ($data['user_id'] ?? 1);

        $schedule = $this->squadService->shareSchedule($squad, $data);

        return response()->json([
            'success' => true,
            'message' => 'Commuting schedule shared successfully.',
            'data'    => $schedule,
        ], 201);
    }

    public function deleteSchedule(int $squadId, int $scheduleId): JsonResponse
    {
        $squad = CarpoolSquad::find($squadId);
        $schedule = CommuteSchedule::find($scheduleId);

        if (!$squad || !$schedule) {
            return response()->json(['success' => false, 'message' => 'Squad or schedule not found.'], 404);
=======
        if (
            $squad->creator_id !== $request->user()->id
            && $schedule->user_id !== $request->user()->id
        ) {
            abort(403, 'You do not have permission to remove this commute schedule.');
>>>>>>> origin/main
        }

        try {
            $this->squadService->deleteSchedule($squad, $schedule);
<<<<<<< HEAD
            return response()->json(['success' => true, 'message' => 'Commuting schedule deleted successfully.']);
        } catch (InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
=======
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('buddies.index')->with('success', 'Commute schedule removed.');
    }

    private function authorizeSquadParticipant(Request $request, CarpoolSquad $squad): void
    {
        $userId = $request->user()->id;
        $isMember = $squad->creator_id === $userId
            || $squad->members()->where('user_id', $userId)->where('status', 'accepted')->exists();

        if (!$isMember) {
            abort(403, 'You must be an active member of this carpool squad.');
>>>>>>> origin/main
        }
    }
}
