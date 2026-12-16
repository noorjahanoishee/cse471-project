<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\PickupPoint;
use App\Models\Ride;
use App\Models\RouteDistance;
use App\Services\CarpoolSquadService;
use App\Services\FareCalculatorService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RideController extends Controller
{
    public function index(Request $request, CarpoolSquadService $squadService)
    {
        $user = $request->user();
        $pickupPoints = PickupPoint::orderBy('is_campus_gate')->orderBy('area')->get();
        $trustedPeerIds = $squadService->getTrustedPeerUserIds($user);

        $rides = Ride::with(['driver', 'vehicle', 'originPoint', 'destinationPoint'])
            ->where('departure_time', '>', now())
            ->where('status', 'open')
            ->where('available_seats', '>', 0)
            ->when($request->filled('origin_point_id'), fn ($q) => $q->where('origin_point_id', $request->origin_point_id))
            ->when($request->filled('destination_point_id'), fn ($q) => $q->where('destination_point_id', $request->destination_point_id))
            ->when($user->same_gender_only, fn ($q) => $q->whereHas('driver', fn ($dq) => $dq->where('gender', $user->gender)))
            ->orderBy('departure_time')
            ->get()
            ->filter(function ($ride) use ($user) {
                if ($ride->same_gender_only && $ride->driver->gender !== $user->gender && $ride->driver_id !== $user->id) {
                    return false;
                }
                return true;
            })
            ->sortBy(function ($ride) use ($trustedPeerIds) {
                $isTrusted = in_array($ride->driver_id, $trustedPeerIds, true) ? 0 : 1;
                return [$isTrusted, $ride->departure_time->timestamp];
            })
            ->values();

        return view('rides.index', compact('rides', 'pickupPoints', 'user', 'trustedPeerIds'));
    }

    public function create(Request $request)
    {
        $user = $request->user()->load('vehicle');
        if (!$user->vehicle) {
            return redirect()->route('profile.edit')->with('error', 'Please configure your vehicle details before posting a ride.');
        }

        $pickupPoints = PickupPoint::orderBy('is_campus_gate')->orderBy('area')->get();
        $distanceMatrix = RouteDistance::all()->map(fn ($r) => [
            'from_id' => $r->from_point_id,
            'to_id' => $r->to_point_id,
            'distance_km' => (float) $r->distance_km,
            'default_toll_bdt' => (float) $r->default_toll_bdt,
        ])->values();

        return view('rides.create', compact('user', 'pickupPoints', 'distanceMatrix'));
    }

    public function store(Request $request, FareCalculatorService $fareCalculator)
    {
        $user = $request->user()->load('vehicle');
        $vehicle = $user->vehicle;

        if (!$vehicle) {
            return redirect()->route('profile.edit')->with('error', 'Please add your vehicle first.');
        }

        $validated = $request->validate([
            'origin_point_id' => ['required', 'exists:pickup_points,id', 'different:destination_point_id'],
            'destination_point_id' => ['required', 'exists:pickup_points,id'],
            'departure_time' => ['required', 'date', 'after:now'],
            'toll_cost' => ['nullable', 'numeric', 'min:0', 'max:2000'],
            'same_gender_only' => ['nullable', 'boolean'],
        ]);

        $route = RouteDistance::findBetween((int) $validated['origin_point_id'], (int) $validated['destination_point_id']);
        if (!$route) {
            return back()->withInput()->with('error', 'No predefined distance exists between the selected pickup and drop-off points.');
        }

        $toll = isset($validated['toll_cost']) ? (float) $validated['toll_cost'] : (float) $route->default_toll_bdt;

        $calc = $fareCalculator->calculate(
            (float) $route->distance_km,
            (float) $vehicle->fuel_efficiency_km_per_unit,
            (float) $vehicle->fuel_price_per_unit,
            $toll,
            1
        );

        Ride::create([
            'driver_id' => $user->id,
            'vehicle_id' => $vehicle->id,
            'origin_point_id' => $validated['origin_point_id'],
            'destination_point_id' => $validated['destination_point_id'],
            'departure_time' => $validated['departure_time'],
            'total_seats' => $vehicle->seat_capacity,
            'available_seats' => $vehicle->seat_capacity,
            'same_gender_only' => $request->boolean('same_gender_only', $user->same_gender_only),
            'distance_km' => $calc['distance_km'],
            'fuel_efficiency_snapshot' => $vehicle->fuel_efficiency_km_per_unit,
            'fuel_price_snapshot' => $vehicle->fuel_price_per_unit,
            'estimated_fuel_cost' => $calc['fuel_cost_bdt'],
            'toll_cost' => $calc['toll_cost_bdt'],
            'total_non_profit_cost' => $calc['total_non_profit_cost_bdt'],
            'vehicle_summary' => $vehicle->summary,
            'status' => 'open',
        ]);

        return redirect()->route('driver.dashboard')->with('success', 'Non-profit ride posted! Distance and fuel cost were calculated automatically.');
    }

    /**
     * Module 2 Feature 5: Allow drivers to edit an upcoming ride and immediately notify confirmed riders.
     */
    public function edit(Request $request, Ride $ride)
    {
        $user = $request->user()->load('vehicle');
        if ($ride->driver_id !== $user->id) {
            abort(403, 'You can only edit your own rides.');
        }

        if (!in_array($ride->status, ['open', 'full'], true)) {
            return redirect()->route('driver.dashboard')->with('error', 'Only active upcoming rides can be edited.');
        }

        $pickupPoints = PickupPoint::orderBy('is_campus_gate')->orderBy('area')->get();
        $distanceMatrix = RouteDistance::all()->map(fn ($r) => [
            'from_id' => $r->from_point_id,
            'to_id' => $r->to_point_id,
            'distance_km' => (float) $r->distance_km,
            'default_toll_bdt' => (float) $r->default_toll_bdt,
        ])->values();

        return view('rides.edit', compact('user', 'ride', 'pickupPoints', 'distanceMatrix'));
    }

    public function update(
        Request $request,
        Ride $ride,
        FareCalculatorService $fareCalculator,
        NotificationService $notificationService
    ) {
        $user = $request->user()->load('vehicle');
        if ($ride->driver_id !== $user->id) {
            abort(403, 'You can only edit your own rides.');
        }

        if (!in_array($ride->status, ['open', 'full'], true)) {
            return redirect()->route('driver.dashboard')->with('error', 'This ride can no longer be edited.');
        }

        $validated = $request->validate([
            'origin_point_id' => ['required', 'exists:pickup_points,id', 'different:destination_point_id'],
            'destination_point_id' => ['required', 'exists:pickup_points,id'],
            'departure_time' => ['required', 'date', 'after:now'],
            'toll_cost' => ['nullable', 'numeric', 'min:0', 'max:2000'],
            'same_gender_only' => ['nullable', 'boolean'],
            'change_note' => ['nullable', 'string', 'max:255'],
        ]);

        $route = RouteDistance::findBetween((int) $validated['origin_point_id'], (int) $validated['destination_point_id']);
        if (!$route) {
            return back()->withInput()->with('error', 'No predefined distance exists between the selected pickup and drop-off points.');
        }

        $vehicle = $user->vehicle;
        $toll = isset($validated['toll_cost']) ? (float) $validated['toll_cost'] : (float) $route->default_toll_bdt;
        $calc = $fareCalculator->calculate(
            (float) $route->distance_km,
            (float) ($vehicle?->fuel_efficiency_km_per_unit ?? $ride->fuel_efficiency_snapshot),
            (float) ($vehicle?->fuel_price_per_unit ?? $ride->fuel_price_snapshot),
            $toll,
            1
        );

        $changes = [];
        if ($ride->departure_time->format('Y-m-d H:i') !== date('Y-m-d H:i', strtotime($validated['departure_time']))) {
            $changes[] = 'departure time changed';
        }
        if ((int) $ride->origin_point_id !== (int) $validated['origin_point_id'] || (int) $ride->destination_point_id !== (int) $validated['destination_point_id']) {
            $changes[] = 'route stops updated';
        }
        if ((float) $ride->toll_cost !== (float) $calc['toll_cost_bdt']) {
            $changes[] = 'toll/fare share updated';
        }
        if (!empty($validated['change_note'])) {
            $changes[] = $validated['change_note'];
        }
        $changeSummary = !empty($changes) ? implode('; ', $changes) : 'ride details were updated';

        $ride->update([
            'origin_point_id' => $validated['origin_point_id'],
            'destination_point_id' => $validated['destination_point_id'],
            'departure_time' => $validated['departure_time'],
            'same_gender_only' => $request->boolean('same_gender_only'),
            'distance_km' => $calc['distance_km'],
            'estimated_fuel_cost' => $calc['fuel_cost_bdt'],
            'toll_cost' => $calc['toll_cost_bdt'],
            'total_non_profit_cost' => $calc['total_non_profit_cost_bdt'],
        ]);

        $ride->refresh();
        $fareCalculator->recalculateRideBookingShares($ride);
        $notifiedCount = $notificationService->notifyRideChanged($ride, $changeSummary);

        return redirect()->route('driver.dashboard')->with(
            'success',
            "Ride updated! {$notifiedCount} rider(s) were notified immediately."
        );
    }

    /**
     * Module 2 Feature 5: Allow drivers to cancel a ride and immediately notify all confirmed riders.
     */
    public function cancel(Request $request, Ride $ride, NotificationService $notificationService)
    {
        if ($ride->driver_id !== $request->user()->id) {
            abort(403, 'You can only cancel your own rides.');
        }

        if (!in_array($ride->status, ['open', 'full'], true)) {
            return back()->with('error', 'This ride is already completed or cancelled.');
        }

        $validated = $request->validate([
            'cancellation_reason' => ['nullable', 'string', 'max:255'],
        ]);

        $ride->update([
            'status' => 'cancelled',
            'available_seats' => 0,
        ]);

        $notifiedCount = $notificationService->notifyRideCancelled($ride, $validated['cancellation_reason'] ?? null);

        return redirect()->route('driver.dashboard')->with(
            'success',
            "Ride cancelled. {$notifiedCount} confirmed/pending rider(s) were notified immediately."
        );
    }

    public function book(
        Request $request,
        Ride $ride,
        FareCalculatorService $fareCalculator,
        NotificationService $notificationService,
        CarpoolSquadService $squadService
    ) {
        $user = $request->user();

        if ($ride->driver_id === $user->id) {
            return back()->with('error', 'You cannot book your own ride.');
        }

        if ($ride->same_gender_only && $ride->driver->gender !== $user->gender) {
            return back()->with('error', 'This ride is restricted to same-gender riders.');
        }

        if ($user->same_gender_only && $ride->driver->gender !== $user->gender) {
            return back()->with('error', 'Your profile is set to Same-Gender-Only rides.');
        }

        $alreadyBooked = Booking::where('ride_id', $ride->id)
            ->where('rider_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($alreadyBooked) {
            return back()->with('error', 'You already have an active booking on this ride.');
        }

        DB::transaction(function () use ($ride, $user, $fareCalculator, $notificationService, $squadService) {
            $freshRide = Ride::lockForUpdate()->with(['driver', 'originPoint', 'destinationPoint'])->findOrFail($ride->id);

            if ($freshRide->available_seats < 1 || $freshRide->status !== 'open') {
                abort(409, 'No seats available on this ride.');
            }

            $freshRide->decrement('available_seats', 1);
            if ($freshRide->fresh()->available_seats === 0) {
                $freshRide->update(['status' => 'full']);
            }

            $booking = Booking::create([
                'ride_id' => $freshRide->id,
                'rider_id' => $user->id,
                'pickup_point_id' => $freshRide->origin_point_id,
                'seats_booked' => 1,
                'distance_km' => $freshRide->distance_km,
                'calculated_fare_share' => $freshRide->currentPerSeatCost(1),
                'status' => 'pending',
            ]);

            $fareCalculator->recalculateRideBookingShares($freshRide);

            $driverTrustedIds = $squadService->getTrustedPeerUserIds($freshRide->driver);
            $isTrustedPeer = in_array($user->id, $driverTrustedIds, true);

            $notificationService->notifyNewRequest($booking, $isTrustedPeer);
        });

        return redirect()->route('bookings.index')->with('success', 'Seat requested! Your non-profit cost share updates dynamically as passengers join.');
    }
}
