<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\SystemNotification;
use App\Services\FareCalculatorService;
use App\Services\SqliteImmediateTransaction;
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
            $allBookings = Booking::with(['ride.originPoint', 'ride.destinationPoint', 'ride.driver.paymentMethod', 'rider.paymentMethod', 'pickupPoint'])
                ->whereHas('ride', fn ($q) => $q->where('driver_id', $user->id))
                ->latest()
                ->get();
        } else {
            $allBookings = Booking::with(['ride.originPoint', 'ride.destinationPoint', 'ride.driver.paymentMethod', 'ride.vehicle', 'rider.paymentMethod', 'pickupPoint'])
                ->where('rider_id', $user->id)
                ->latest()
                ->get();
        }

        $currentBookings = $allBookings->filter(fn ($b) => $b->isActive());
        $pastBookings = $allBookings->filter(fn ($b) => !$b->isActive());

        return view('bookings.index', compact('user', 'currentBookings', 'pastBookings'));
    }

    public function updateStatus(
        Request $request,
        Booking $booking,
        FareCalculatorService $fareCalculator,
        SqliteImmediateTransaction $transaction
    )
    {
        $user = $request->user();
        $validated = $request->validate([
            'status' => ['required', 'in:confirmed,declined,cancelled'],
        ]);
        $newStatus = $validated['status'];

        $transaction->run(function () use ($booking, $fareCalculator, $newStatus, $user): void {
            $lockedBooking = Booking::query()->findOrFail($booking->id);
            $ride = $lockedBooking->ride()->with(['originPoint', 'destinationPoint'])->firstOrFail();
            $wasActive = $lockedBooking->isActive();

            if ($newStatus === 'cancelled') {
                abort_unless($lockedBooking->rider_id === $user->id, 403);
                abort_unless($wasActive, 409, 'Only active bookings can be cancelled.');
                abort_if($ride->departure_time->lte(now()->addMinutes(config('rides.cancellation_cutoff_minutes', 120))), 422, 'Bookings can no longer be cancelled this close to departure.');
            } else {
                abort_unless($ride->driver_id === $user->id, 403, 'Only the ride driver can update this booking.');
                $allowedFrom = match ($newStatus) {
                    'confirmed', 'declined' => ['pending'],
                    default => [],
                };
                abort_unless(in_array($lockedBooking->status, $allowedFrom, true), 409, 'This booking cannot transition to the requested status.');
            }

            $lockedBooking->update(['status' => $newStatus]);

            if ($wasActive && in_array($newStatus, ['declined', 'cancelled'], true) && !in_array($ride->status, ['cancelled', 'completed'], true)) {
                $ride->available_seats = min($ride->total_seats, $ride->available_seats + $lockedBooking->seats_booked);
                $ride->status = $ride->available_seats > 0 ? 'open' : 'full';
                $ride->save();
            }

            $fareCalculator->recalculateRideBookingShares($ride);

            $targetUserId = $user->id === $ride->driver_id ? $lockedBooking->rider_id : $ride->driver_id;
            $label = match ($newStatus) {
                'confirmed' => 'Booking accepted',
                'declined' => 'Booking declined',
                default => 'Booking cancelled',
            };
            SystemNotification::notifyOnce(
                $targetUserId,
                $label,
                "Booking #{$lockedBooking->id} ({$ride->originPoint->name} to {$ride->destinationPoint->name}) is now {$newStatus}.",
                'booking_' . $newStatus,
                'booking-status:' . $lockedBooking->id . ':' . $newStatus,
                $newStatus === 'confirmed' ? 'success' : 'warning'
            );
        });

        return back()->with('success', 'Booking status updated to ' . ucfirst($newStatus) . '.');
    }

}
