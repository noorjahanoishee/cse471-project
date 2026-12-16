<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\CarpoolSquadService;
use App\Services\FareCalculatorService;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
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
                ->whereHas('ride', fn ($q) => $q->where('driver_id', $user->id))
                ->latest()
                ->get();
        } else {
            $allBookings = Booking::with(['ride.originPoint', 'ride.destinationPoint', 'ride.driver', 'ride.vehicle', 'rider'])
                ->where('rider_id', $user->id)
                ->latest()
                ->get();
        }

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
        $user = $request->user();
        $ride = $booking->ride;

        $validated = $request->validate([
            'status' => ['required', 'in:confirmed,declined,cancelled,completed'],
        ]);

        $newStatus = $validated['status'];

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

        if ($wasActive && in_array($newStatus, ['declined', 'cancelled'], true)) {
            $ride->increment('available_seats', $booking->seats_booked);
            if ($ride->status === 'full') {
                $ride->update(['status' => 'open']);
            }
        }

        $fareCalculator->recalculateRideBookingShares($ride);

        // Module 2 Feature 5: Specific disappearing notification by status (acceptance/decline/cancellation)
        $notificationService->notifyBookingStatusChange($booking, $newStatus, $user);

        return back()->with('success', 'Booking status updated to ' . ucfirst($newStatus) . '.');
    }

    public function markNotificationsRead(Request $request)
    {
        $request->user()->systemNotifications()->where('is_read', false)->update([
            'is_read' => true,
            'dismissed_at' => now(),
        ]);

        return back();
    }
}
