<?php

/**
<<<<<<< HEAD
 * Controller: BuddyController (Module M1-4)
 *
 * What this file does:
 * Handles trusted buddy management (list, add, update, remove) for both the
 * Blade demo page (`/buddies`) and REST API endpoints (`/api/buddies`).
 *
 * Why it exists:
 * Refactors the original BuddyController to use `BuddyRequest` validation and
 * `CarpoolSquadService`, keeping business logic out of the controller.
 *
 * How it connects with other modules:
 * - Uses `BuddyRequest` (M1-4) for validation.
 * - Uses `CarpoolSquadService` (M1-4) for database operations.
 * - Works alongside `CarpoolSquadController` inside Module M1-4.
=======
 * Controller: BuddyController (Module 1 Feature 4)
 *
 * Manages the student's Trusted Buddy List & Carpool Squad hub.
>>>>>>> origin/main
 */

namespace App\Http\Controllers;

use App\Http\Requests\BuddyRequest;
use App\Models\Buddy;
<<<<<<< HEAD
use App\Services\CarpoolSquadService;
use Illuminate\Http\JsonResponse;
=======
use App\Models\User;
use App\Services\CarpoolSquadService;
>>>>>>> origin/main
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BuddyController extends Controller
{
    public function __construct(
        private readonly CarpoolSquadService $squadService
<<<<<<< HEAD
    ) {}

    // ==================== Web Blade Methods ====================

    public function index(Request $request): View
    {
        $userId = (int) ($request->user()?->id ?? 1);
        $buddies = $this->squadService->getAllBuddies($userId);
        $squads = $this->squadService->getAllSquads($userId);

        return view('buddies.index', compact('buddies', 'squads'));
=======
    ) {
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $buddies = $this->squadService->getAllBuddies($user->id);
        $squads = $this->squadService->getAllSquads($user->id);

        $campusPeers = User::where('id', '!=', $user->id)
            ->where('role', '!=', 'admin')
            ->where('account_status', '!=', 'removed')
            ->orderBy('name')
            ->get(['id', 'name', 'student_id', 'role', 'phone', 'home_area']);

        return view('buddies.index', compact('user', 'buddies', 'squads', 'campusPeers'));
>>>>>>> origin/main
    }

    public function store(BuddyRequest $request): RedirectResponse
    {
        $data = $request->validated();
<<<<<<< HEAD
        $data['user_id'] = $request->user()?->id ?? ($data['user_id'] ?? 1);

        $this->squadService->createBuddy($data);

        return redirect()->route('buddies.index')->with('success', 'Buddy added successfully!');
    }

    public function destroy(int $id): RedirectResponse
    {
        $buddy = Buddy::findOrFail($id);
        $this->squadService->deleteBuddy($buddy);

        return redirect()->route('buddies.index')->with('success', 'Buddy removed successfully!');
    }

    // ==================== REST API Methods ====================

    /**
     * GET /api/buddies
     * List all trusted buddies (optionally filtered by user_id).
     */
    public function apiIndex(Request $request): JsonResponse
    {
        $userId = $request->query('user_id');
        $buddies = $this->squadService->getAllBuddies($userId !== null ? (int) $userId : null);

        return response()->json([
            'success' => true,
            'message' => 'Trusted buddies retrieved successfully.',
            'data'    => $buddies,
        ]);
    }

    /**
     * POST /api/buddies
     * Add a new trusted buddy.
     */
    public function apiStore(BuddyRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()?->id ?? ($data['user_id'] ?? 1);

        $buddy = $this->squadService->createBuddy($data);

        return response()->json([
            'success' => true,
            'message' => 'Trusted buddy added successfully.',
            'data'    => $buddy,
        ], 201);
    }

    /**
     * PUT /api/buddies/{id}
     * Update a trusted buddy's details or trust status.
     */
    public function apiUpdate(BuddyRequest $request, int $id): JsonResponse
    {
        $buddy = Buddy::find($id);

        if (!$buddy) {
            return response()->json([
                'success' => false,
                'message' => 'Buddy not found.',
            ], 404);
        }

        $updated = $this->squadService->updateBuddy($buddy, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Trusted buddy updated successfully.',
            'data'    => $updated,
        ]);
    }

    /**
     * DELETE /api/buddies/{id}
     * Remove a trusted buddy.
     */
    public function apiDestroy(int $id): JsonResponse
    {
        $buddy = Buddy::find($id);

        if (!$buddy) {
            return response()->json([
                'success' => false,
                'message' => 'Buddy not found.',
            ], 404);
        }

        $this->squadService->deleteBuddy($buddy);

        return response()->json([
            'success' => true,
            'message' => 'Trusted buddy deleted successfully.',
        ]);
=======
        $data['user_id'] = $request->user()->id;
        $data['is_trusted'] = $request->boolean('is_trusted', true);

        if (!empty($data['buddy_user_id']) && (int) $data['buddy_user_id'] === $request->user()->id) {
            return back()->with('error', 'You cannot add yourself as a buddy.');
        }

        $this->squadService->createBuddy($data);

        return redirect()->route('buddies.index')->with('success', 'Trusted buddy added to your carpool list!');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $buddy = Buddy::where('id', $id)->where('user_id', $request->user()->id)->firstOrFail();
        $this->squadService->deleteBuddy($buddy);

        return redirect()->route('buddies.index')->with('success', 'Buddy removed from your trusted list.');
>>>>>>> origin/main
    }
}
