<?php

namespace App\Http\Controllers;

use App\Models\Booking;
<<<<<<< HEAD
use App\Models\SystemNotification;
use App\Services\FareCalculatorService;
=======
use App\Services\CarpoolSquadService;
use App\Services\FareCalculatorService;
use App\Services\NotificationService;
>>>>>>> origin/main
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
<<<<<<< HEAD
     * Module 1 Feature 2:
     * Unified view of Current (active) and Past bookings for both drivers and riders.
     * Contact details of the other party are passed ONLY when booking is active (pending/confirmed).
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isDriver()) {
            $allBookings = Booking::with(['ride.originPoint', 'ride.destinationPoint', 'ride.driver', 'rider', 'ratings'])
=======
     * Unified view of Current (active) and Past bookings for both drivers and riders.
     * - M1-2: Contact details visible only when booking is active.
     * - M1-4: Ride requests from Trusted Buddies & Carpool Squad peers are prioritized first.
     */
    public function index(Request $request, CarpoolSquadService $squadService)
    {
        $user = $request->user();
        $trustedPeerIds = $squadService->getTrustedPeerUserIds($user);

        if ($user->isDriver()) {
            $allBookings = Booking::with(['ride.originPoint', 'ride.destinationPoint', 'ride.driver', 'ride.vehicle', 'rider'])
>>>>>>> origin/main
                ->whereHas('ride', fn ($q) => $q->where('driver_id', $user->id))
                ->latest()
                ->get();
        } else {
<<<<<<< HEAD
            $allBookings = Booking::with(['ride.originPoint', 'ride.destinationPoint', 'ride.driver', 'ride.vehicle', 'rider', 'ratings'])
=======
            $allBookings = Booking::with(['ride.originPoint', 'ride.destinationPoint', 'ride.driver', 'ride.vehicle', 'rider'])
>>>>>>> origin/main
                ->where('rider_id', $user->id)
                ->latest()
                ->get();
        }

<<<<<<< HEAD
        $currentBookings = $allBookings->filter(fn ($b) => $b->isActive());
        $pastBookings = $allBookings->filter(fn ($b) => !$b->isActive());

        return view('bookings.index', compact('user', 'currentBookings', 'pastBookings'));
    }

    public function updateStatus(Request $request, Booking $booking, FareCalculatorService $fareCalculator)
    {
=======
        $currentBookings = $allBookings
            ->filter(fn ($b) => $b->isActive())
            ->sortBy(function ($b) use ($user, $trustedPeerIds) {
                $counterpartyId = $user->isDriver() ? $b->rider_id : $b->ride->driver_id;
                $priority = in_array($counterpartyId, $trustedPeerIds, true) ? 0 : 1;
                $statusRank = $b->status === 'pending' ? 0 : 1;
                return [$priority, $statusRank, -$b->id];
            })
            ->values();

        $pastBookings = $allBookings->filter(fn ($b) => !$b->isActive())->values();

        return view('bookings.index', compact('user', 'currentBookings', 'pastBookings', 'trustedPeerIds'));
    }

    public function updateStatus(
        Request $request,
        Booking $booking,
        FareCalculatorService $fareCalculator,
        NotificationService $notificationService
    ) {
>>>>>>> origin/main
        $user = $request->user();
        $ride = $booking->ride;

        $validated = $request->validate([
            'status' => ['required', 'in:confirmed,declined,cancelled,completed'],
        ]);

        $newStatus = $validated['status'];

<<<<<<< HEAD
        // Authorization checks
=======
>>>>>>> origin/main
        if ($newStatus === 'cancelled') {
            if ($booking->rider_id !== $user->id && $ride->driver_id !== $user->id) {
                abort(403);
            }
        } else {
            if ($ride->driver_id !== $user->id) {
                abort(403, 'Only the ride driver can confirm, decline, or complete bookings.');
            }
        }

        $wasActive = $booking->isActive();
        $booking->update(['status' => $newStatus]);

<<<<<<< HEAD
        // Restore seat if declined or cancelled
=======
>>>>>>> origin/main
        if ($wasActive && in_array($newStatus, ['declined', 'cancelled'], true)) {
            $ride->increment('available_seats', $booking->seats_booked);
            if ($ride->status === 'full') {
                $ride->update(['status' => 'open']);
            }
        }

        $fareCalculator->recalculateRideBookingShares($ride);

<<<<<<< HEAD
        // Notify the other party
        $targetUserId = $user->id === $ride->driver_id ? $booking->rider_id : $ride->driver_id;
        SystemNotification::notify(
            $targetUserId,
            'Booking Status Updated',
            "Booking #{$booking->id} ({$ride->originPoint->name} → {$ride->destinationPoint->name}) is now " . strtoupper($newStatus) . '.',
            $newStatus === 'confirmed' || $newStatus === 'completed' ? 'success' : 'warning'
        );
=======
        // Module 2 Feature 5: Specific disappearing notification by status (acceptance/decline/cancellation)
        $notificationService->notifyBookingStatusChange($booking, $newStatus, $user);
>>>>>>> origin/main

        return back()->with('success', 'Booking status updated to ' . ucfirst($newStatus) . '.');
    }

    public function markNotificationsRead(Request $request)
    {
<<<<<<< HEAD
        $request->user()->systemNotifications()->where('is_read', false)->update(['is_read' => true]);
=======
        $request->user()->systemNotifications()->where('is_read', false)->update([
            'is_read' => true,
            'dismissed_at' => now(),
        ]);

>>>>>>> origin/main
        return back();
    }
}
