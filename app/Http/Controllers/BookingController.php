<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\SystemNotification;
use App\Services\FareCalculatorService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Module 1 Feature 2:
     * Unified view of Current (active) and Past bookings for both drivers and riders.
     * Contact details of the other party are passed ONLY when booking is active (pending/confirmed).
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isDriver()) {
            $allBookings = Booking::with(['ride.originPoint', 'ride.destinationPoint', 'ride.driver', 'rider', 'ratings'])
                ->whereHas('ride', fn ($q) => $q->where('driver_id', $user->id))
                ->latest()
                ->get();
        } else {
            $allBookings = Booking::with(['ride.originPoint', 'ride.destinationPoint', 'ride.driver', 'ride.vehicle', 'rider', 'ratings'])
                ->where('rider_id', $user->id)
                ->latest()
                ->get();
        }

        $currentBookings = $allBookings->filter(fn ($b) => $b->isActive());
        $pastBookings = $allBookings->filter(fn ($b) => !$b->isActive());

        return view('bookings.index', compact('user', 'currentBookings', 'pastBookings'));
    }

    public function updateStatus(Request $request, Booking $booking, FareCalculatorService $fareCalculator)
    {
        $user = $request->user();
        $ride = $booking->ride;

        $validated = $request->validate([
            'status' => ['required', 'in:confirmed,declined,cancelled,completed'],
        ]);

        $newStatus = $validated['status'];

        // Authorization checks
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

        // Restore seat if declined or cancelled
        if ($wasActive && in_array($newStatus, ['declined', 'cancelled'], true)) {
            $ride->increment('available_seats', $booking->seats_booked);
            if ($ride->status === 'full') {
                $ride->update(['status' => 'open']);
            }
        }

        $fareCalculator->recalculateRideBookingShares($ride);

        // Notify the other party
        $targetUserId = $user->id === $ride->driver_id ? $booking->rider_id : $ride->driver_id;
        SystemNotification::notify(
            $targetUserId,
            'Booking Status Updated',
            "Booking #{$booking->id} ({$ride->originPoint->name} → {$ride->destinationPoint->name}) is now " . strtoupper($newStatus) . '.',
            $newStatus === 'confirmed' || $newStatus === 'completed' ? 'success' : 'warning'
        );

        return back()->with('success', 'Booking status updated to ' . ucfirst($newStatus) . '.');
    }

    public function markNotificationsRead(Request $request)
    {
        $request->user()->systemNotifications()->where('is_read', false)->update(['is_read' => true]);
        return back();
    }
}
