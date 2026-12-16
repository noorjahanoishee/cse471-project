<?php

namespace App\Http\Controllers;

use App\Models\PickupPoint;
use App\Models\RouteDistance;
use App\Models\SystemNotification;
use App\Models\User;
<<<<<<< HEAD
=======
use App\Services\ComplaintService;
>>>>>>> origin/main
use Illuminate\Http\Request;

class AdminController extends Controller
{
<<<<<<< HEAD
    public function approveDriver(User $user)
=======
    public function approveDriver(Request $request, User $user, ComplaintService $complaintService)
>>>>>>> origin/main
    {
        if ($user->role !== 'driver') {
            return back()->with('error', 'Selected user is not a driver.');
        }

        $user->update([
            'driver_status' => 'approved',
            'rejection_reason' => null,
        ]);

<<<<<<< HEAD
=======
        $complaintService->logAction(
            $request->user(),
            $user,
            'approve_driver',
            'Verified driving license and vehicle profile; approved driver application.'
        );

>>>>>>> origin/main
        SystemNotification::notify(
            $user->id,
            'Driver Application Approved',
            'Congratulations! Your license and vehicle were verified. You can now post rides on Bracu Ride Share.',
<<<<<<< HEAD
            'success'
        );

        return back()->with('success', "Approved driver {$user->name} ({$user->student_id}).");
    }

    public function rejectDriver(Request $request, User $user)
=======
            'success',
            'admin_action'
        );

        return back()->with('success', "Approved driver {$user->name} ({$user->student_id}). Action logged.");
    }

    public function rejectDriver(Request $request, User $user, ComplaintService $complaintService)
>>>>>>> origin/main
    {
        if ($user->role !== 'driver') {
            return back()->with('error', 'Selected user is not a driver.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:255'],
        ]);

        $user->update([
            'driver_status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
        ]);

<<<<<<< HEAD
=======
        $complaintService->logAction(
            $request->user(),
            $user,
            'reject_driver',
            $validated['rejection_reason']
        );

>>>>>>> origin/main
        SystemNotification::notify(
            $user->id,
            'Driver Application Rejected',
            'Reason: ' . $validated['rejection_reason'],
<<<<<<< HEAD
            'danger'
        );

        return back()->with('success', "Rejected driver application for {$user->name}.");
=======
            'danger',
            'admin_action'
        );

        return back()->with('success', "Rejected driver application for {$user->name}. Action logged.");
>>>>>>> origin/main
    }

    public function storePickupPoint(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'area' => ['required', 'string', 'max:100'],
            'landmark' => ['nullable', 'string', 'max:150'],
            'is_campus_gate' => ['nullable', 'boolean'],
        ]);

        PickupPoint::create([
            'name' => $validated['name'],
            'area' => $validated['area'],
            'landmark' => $validated['landmark'] ?? null,
            'is_campus_gate' => $request->boolean('is_campus_gate'),
        ]);

        return back()->with('success', 'Predefined pickup point added.');
    }

    public function storeRouteDistance(Request $request)
    {
        $validated = $request->validate([
            'from_point_id' => ['required', 'exists:pickup_points,id', 'different:to_point_id'],
            'to_point_id' => ['required', 'exists:pickup_points,id'],
            'distance_km' => ['required', 'numeric', 'min:0.5', 'max:150'],
            'default_toll_bdt' => ['required', 'numeric', 'min:0', 'max:2000'],
        ]);

        RouteDistance::updateOrCreate(
            [
                'from_point_id' => $validated['from_point_id'],
                'to_point_id' => $validated['to_point_id'],
            ],
            [
                'distance_km' => $validated['distance_km'],
                'default_toll_bdt' => $validated['default_toll_bdt'],
            ]
        );

        return back()->with('success', 'Route distance and toll configuration saved.');
    }
}
