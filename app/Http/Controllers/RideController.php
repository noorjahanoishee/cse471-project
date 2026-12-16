<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\PickupPoint;
use App\Models\Ride;
use App\Models\RideSchedule;
use App\Models\RideStop;
use App\Models\RouteDistance;
use App\Services\FareCalculatorService;
use App\Services\FareLedgerService;
use App\Services\LoyaltyService;
use App\Services\SqliteImmediateTransaction;
use App\Services\TrustScoreService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class RideController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $pickupPoints = PickupPoint::orderBy('is_campus_gate')->orderBy('area')->get();

        $rides = Ride::with(['driver', 'vehicle', 'originPoint', 'destinationPoint', 'stops.pickupPoint'])
            ->where('departure_time', '>', now())
            ->where('status', 'open')
            ->where('available_seats', '>', 0)
            ->when($request->filled('origin_point_id'), fn ($q) => $q->where('origin_point_id', $request->origin_point_id))
            ->when($request->filled('destination_point_id'), fn ($q) => $q->where('destination_point_id', $request->destination_point_id))
            ->when($user->same_gender_only, fn ($q) => $q->whereHas('driver', fn ($dq) => $dq->where('gender', $user->gender)))
            ->orderBy('departure_time')
            ->get()
            ->filter(function ($ride) use ($user) {
                // Respect driver's same-gender-only preference too
                if ($ride->same_gender_only && $ride->driver->gender !== $user->gender && $ride->driver_id !== $user->id) {
                    return false;
                }
                return true;
            })
            ->sort(function (Ride $a, Ride $b): int {
                $verifiedCmp = ((int) $b->driver->is_verified_trusted) <=> ((int) $a->driver->is_verified_trusted);
                if ($verifiedCmp !== 0) {
                    return $verifiedCmp;
                }

                $scoreCmp = ((float) $b->driver->trust_score) <=> ((float) $a->driver->trust_score);
                if ($scoreCmp !== 0) {
                    return $scoreCmp;
                }

                return $a->departure_time->timestamp <=> $b->departure_time->timestamp;
            })
            ->values();

        return view('rides.index', compact('rides', 'pickupPoints', 'user'));
    }

    public function create(Request $request)
    {
        $user = $request->user()->load('vehicle');
        if ($user->isTrustRestricted()) {
            return redirect()->route('trust.index')->with('error', $user->trust_warning_message ?: 'Your account is restricted from posting rides due to a low trust score.');
        }
        if (!$user->vehicle) {
            return redirect()->route('profile.edit')->with('error', 'Please configure your vehicle details before posting a ride.');
        }

        $pickupPoints = PickupPoint::with('areaRecord')->orderBy('is_campus_gate')->orderBy('area')->get();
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
        if ($user->isTrustRestricted()) {
            return redirect()->route('trust.index')->with('error', $user->trust_warning_message ?: 'Your account is restricted from posting rides due to a low trust score.');
        }
        $vehicle = $user->vehicle;

        if (!$vehicle) {
            return redirect()->route('profile.edit')->with('error', 'Please add your vehicle first.');
        }

        $validated = $request->validate([
            'origin_point_id' => ['required', 'exists:pickup_points,id', 'different:destination_point_id'],
            'destination_point_id' => ['required', 'exists:pickup_points,id'],
            'stop_point_ids' => ['nullable', 'array', 'max:10'],
            'stop_point_ids.*' => ['nullable', 'integer', 'exists:pickup_points,id'],
            'schedule_mode' => ['required', 'in:one_time,recurring'],
            'departure_time' => ['required_if:schedule_mode,one_time', 'nullable', 'date', 'after:now'],
            'schedule_start_date' => ['required_if:schedule_mode,recurring', 'nullable', 'date', 'after_or_equal:today'],
            'schedule_end_date' => ['required_if:schedule_mode,recurring', 'nullable', 'date', 'after_or_equal:schedule_start_date'],
            'recurring_departure_time' => ['required_if:schedule_mode,recurring', 'nullable', 'date_format:H:i'],
            'weekdays' => ['required_if:schedule_mode,recurring', 'array', 'min:1'],
            'weekdays.*' => ['integer', 'between:0,4'],
            'fare_method' => ['required', 'in:equal_split,driver_price'],
            'price_per_seat' => ['required_if:fare_method,driver_price', 'nullable', 'numeric', 'gt:0', 'max:100000'],
            'toll_cost' => ['nullable', 'numeric', 'min:0', 'max:2000'],
            'same_gender_only' => ['nullable', 'boolean'],
        ]);

        $destination = PickupPoint::findOrFail($validated['destination_point_id']);
        if (!$destination->is_campus_gate) {
            return back()->withInput()->withErrors(['destination_point_id' => 'The destination must be an approved campus gate.']);
        }

        $stopPointIds = array_values(array_filter(array_map('intval', $validated['stop_point_ids'] ?? []), fn ($id) => $id > 0));
        $validated['same_gender_only'] = $request->boolean('same_gender_only', $user->same_gender_only);
        if (count(array_unique($stopPointIds)) !== count($stopPointIds)) {
            return back()->withInput()->withErrors(['stop_point_ids' => 'A pickup point can appear only once in the ordered stops.']);
        }
        if (in_array((int) $validated['origin_point_id'], $stopPointIds, true) || in_array((int) $validated['destination_point_id'], $stopPointIds, true)) {
            return back()->withInput()->withErrors(['stop_point_ids' => 'Stops must be unique pickup points between the origin and campus gate.']);
        }
        if (!empty($stopPointIds) && PickupPoint::whereIn('id', $stopPointIds)->where('is_campus_gate', true)->exists()) {
            return back()->withInput()->withErrors(['stop_point_ids' => 'Campus gates cannot be intermediate pickup stops.']);
        }

        if ($validated['schedule_mode'] === 'recurring') {
            $start = Carbon::parse($validated['schedule_start_date']);
            $end = Carbon::parse($validated['schedule_end_date']);
            if ($start->diffInDays($end) > 90) {
                return back()->withInput()->withErrors(['schedule_end_date' => 'A recurring schedule can span at most 90 days.']);
            }
        }

        $route = RouteDistance::findBetween((int) $validated['origin_point_id'], (int) $validated['destination_point_id']);
        if (!$route) {
            return back()->withInput()->with('error', 'No predefined distance exists between the selected pickup and drop-off points.');
        }

        $toll = isset($validated['toll_cost']) ? (float) $validated['toll_cost'] : (float) $route->default_toll_bdt;
        $rideCount = DB::transaction(function () use ($user, $vehicle, $fareCalculator, $route, $validated, $stopPointIds, $toll): int {
            if ($validated['schedule_mode'] !== 'recurring') {
                $this->createRideInstance($user, $vehicle, $fareCalculator, $route, $validated, $stopPointIds, $toll, $validated['departure_time']);

                return 1;
            }

            $schedule = RideSchedule::create([
                'driver_id' => $user->id,
                'start_date' => $validated['schedule_start_date'],
                'end_date' => $validated['schedule_end_date'],
                'departure_time' => $validated['recurring_departure_time'],
                'weekdays' => array_values(array_unique(array_map('intval', $validated['weekdays']))),
                'is_active' => true,
            ]);
            $start = Carbon::parse($schedule->start_date)->startOfDay();
            $end = Carbon::parse($schedule->end_date)->startOfDay();
            $created = 0;
            for ($date = $start; $date->lte($end); $date->addDay()) {
                if (!in_array($date->dayOfWeek, $schedule->weekdays, true)) {
                    continue;
                }

                $departureTime = $date->format('Y-m-d') . ' ' . $schedule->departure_time;
                $this->createRideInstance($user, $vehicle, $fareCalculator, $route, $validated, $stopPointIds, $toll, $departureTime, $schedule->id, $date->toDateString());
                $created++;
            }

            return $created;
        });

        return redirect()->route('driver.dashboard')->with('success', "Published {$rideCount} ride instance(s) with {$validated['fare_method']} fare calculation.");
    }

    public function update(Request $request, Ride $ride, FareCalculatorService $fareCalculator)
    {
        abort_unless($ride->driver_id === $request->user()->id, 403);
        abort_unless(in_array($ride->status, ['open', 'full'], true) && $ride->departure_time->isFuture(), 409, 'Only upcoming active rides can be edited.');

        $validated = $request->validate([
            'departure_time' => ['required', 'date', 'after:now'],
            'toll_cost' => ['required', 'numeric', 'min:0', 'max:2000'],
            'fare_method' => ['required', 'in:equal_split,driver_price'],
            'price_per_seat' => ['required_if:fare_method,driver_price', 'nullable', 'numeric', 'gt:0', 'max:100000'],
            'stop_point_ids' => ['nullable', 'array', 'max:10'],
            'stop_point_ids.*' => ['nullable', 'integer', 'exists:pickup_points,id'],
        ]);
        $hasStopInput = $request->input('stop_point_ids') !== null;
        $oldStopIds = $ride->stops()->pluck('pickup_point_id')->map(fn ($id) => (int) $id)->all();
        $stopPointIds = $hasStopInput
            ? array_values(array_filter(array_map('intval', $validated['stop_point_ids'] ?? []), fn ($id) => $id > 0))
            : array_values(array_filter($oldStopIds, fn ($id) => $id !== (int) $ride->origin_point_id));
        if (count(array_unique($stopPointIds)) !== count($stopPointIds)
            || in_array((int) $ride->origin_point_id, $stopPointIds, true)
            || in_array((int) $ride->destination_point_id, $stopPointIds, true)
            || PickupPoint::whereIn('id', $stopPointIds)->where('is_campus_gate', true)->exists()) {
            return back()->withInput()->withErrors(['stop_point_ids' => 'Pickup stops must be approved non-campus points before the destination.']);
        }
        $requiredStops = $ride->bookings()->whereIn('status', ['pending', 'confirmed'])->pluck('pickup_point_id')->map(fn ($id) => (int) $id)->all();
        $allowedStops = $hasStopInput ? array_merge([(int) $ride->origin_point_id], $stopPointIds) : ($oldStopIds ?: [(int) $ride->origin_point_id]);
        if (array_diff($requiredStops, $allowedStops)) {
            return back()->withInput()->withErrors(['stop_point_ids' => 'Keep every pickup point already selected by an active rider.']);
        }

        $changed = [];
        $departureTimeChanged = !$ride->departure_time->equalTo(Carbon::parse($validated['departure_time']));
        if ($departureTimeChanged) {
            $changed[] = 'departure time';
        }
        if ((float) $ride->toll_cost !== (float) $validated['toll_cost']) {
            $changed[] = 'toll cost';
        }
        if ($ride->fare_method !== $validated['fare_method'] || (float) $ride->price_per_seat !== (float) ($validated['price_per_seat'] ?? 0)) {
            $changed[] = 'fare method or price';
        }
        $newOrderedStops = array_merge([(int) $ride->origin_point_id], $stopPointIds);
        if ($hasStopInput && $oldStopIds !== $newOrderedStops) {
            $changed[] = 'pickup stop order';
        }

        DB::transaction(function () use ($ride, $fareCalculator, $validated, $hasStopInput, $newOrderedStops): void {
            $ride->departure_time = $validated['departure_time'];
            $ride->toll_cost = $validated['toll_cost'];
            $ride->fare_method = $validated['fare_method'];
            $ride->price_per_seat = $validated['fare_method'] === 'driver_price' ? $validated['price_per_seat'] : null;
            $calculated = $fareCalculator->calculate(
                (float) $ride->distance_km,
                (float) $ride->fuel_efficiency_snapshot,
                (float) $ride->fuel_price_snapshot,
                (float) $ride->toll_cost,
                1
            );
            $ride->estimated_fuel_cost = $calculated['fuel_cost_bdt'];
            $ride->total_non_profit_cost = $calculated['total_non_profit_cost_bdt'];
            $ride->save();

            if ($hasStopInput) {
                $ride->stops()->delete();
                foreach ($newOrderedStops as $index => $pickupPointId) {
                    RideStop::create(['ride_id' => $ride->id, 'pickup_point_id' => $pickupPointId, 'stop_order' => $index + 1]);
                }
            }
        });

        return back()->with('success', $changed ? 'Ride details updated.' : 'Ride details saved.');
    }

    public function cancel(Request $request, Ride $ride, SqliteImmediateTransaction $transaction, LoyaltyService $loyaltyService, TrustScoreService $trustScoreService)
    {
        abort_unless($ride->driver_id === $request->user()->id, 403);
        $transaction->run(function () use ($ride, $loyaltyService, $trustScoreService): void {
            $ride->refresh();
            abort_unless(in_array($ride->status, ['open', 'full'], true), 409, 'This ride is no longer active.');
            $activeBookings = $ride->bookings()->whereIn('status', ['pending', 'confirmed'])->get();
            $ride->bookings()->whereIn('status', ['pending', 'confirmed'])->update(['status' => 'cancelled', 'updated_at' => now()]);
            $ride->update(['status' => 'cancelled', 'available_seats' => 0]);

            foreach ($activeBookings as $booking) {
                $loyaltyService->refundRedeemedCashback($booking->fresh());
            }

            if ($ride->driver) {
                $trustScoreService->recalculateForUser($ride->driver, 'ride_cancelled');
            }
        });

        return back()->with('success', 'Ride cancelled.');
    }

    public function complete(Request $request, Ride $ride, SqliteImmediateTransaction $transaction, FareLedgerService $ledgerService, LoyaltyService $loyaltyService, TrustScoreService $trustScoreService)
    {
        abort_unless($ride->driver_id === $request->user()->id, 403);
        abort_if($ride->departure_time->isFuture(), 422, 'A ride cannot be completed before its departure time.');
        $transaction->run(function () use ($ride, $ledgerService, $loyaltyService, $trustScoreService): void {
            $ride->refresh();
            abort_unless(in_array($ride->status, ['open', 'full'], true), 409, 'This ride cannot be completed.');
            $confirmedBookings = $ride->bookings()->where('status', 'confirmed')->with('rider')->get();
            $ride->bookings()->where('status', 'pending')->update(['status' => 'cancelled', 'updated_at' => now()]);
            $ride->bookings()->where('status', 'confirmed')->update(['status' => 'completed', 'updated_at' => now()]);
            $ride->update(['status' => 'completed', 'available_seats' => 0]);
            $ledgerService->recordCompletedRide($ride);

            if ($ride->driver) {
                $trustScoreService->recalculateForUser($ride->driver, 'ride_completed');
            }

            foreach ($confirmedBookings as $booking) {
                $freshBooking = $booking->fresh();
                if ($freshBooking->rider) {
                    $loyaltyService->awardCompletionCashback($freshBooking);
                    $trustScoreService->recalculateForUser($freshBooking->rider, 'ride_completed');
                }
            }
        });

        return back()->with('success', 'Ride marked completed.');
    }

    public function book(
        Request $request,
        Ride $ride,
        FareCalculatorService $fareCalculator,
        SqliteImmediateTransaction $transaction,
        LoyaltyService $loyaltyService
    )
    {
        $user = $request->user();

        if ($ride->driver_id === $user->id) {
            return back()->with('error', 'You cannot book your own ride.');
        }
        abort_unless($user->isRider(), 403, 'Only rider accounts can request a seat.');

        $validated = $request->validate([
            'pickup_point_id' => ['nullable', 'integer', 'exists:pickup_points,id'],
            'loyalty_benefit' => ['nullable', 'in:auto,discount,cashback,cashback_redeem,none'],
        ]);

        $error = $transaction->run(function () use ($ride, $user, $fareCalculator, $loyaltyService, $validated): ?string {
            $freshRide = Ride::query()->with('driver')->findOrFail($ride->id);
            $freshUser = $user->fresh();

            if ($freshRide->driver_id === $freshUser->id) {
                return 'You cannot book your own ride.';
            }
            if ($freshUser->isTrustRestricted()) {
                return $freshUser->trust_warning_message ?: 'Your account is currently restricted due to a low trust score.';
            }
            if ($freshRide->same_gender_only && $freshRide->driver->gender !== $freshUser->gender) {
                return 'This ride is restricted to same-gender riders.';
            }
            if (Booking::query()->where('ride_id', $freshRide->id)->where('rider_id', $freshUser->id)->whereIn('status', ['pending', 'confirmed'])->exists()) {
                return 'You already have an active booking for this ride. You cannot book it again.';
            }
            if ($freshRide->status === 'full' || ($freshRide->status === 'open' && $freshRide->available_seats < 1)) {
                return 'This ride is full. Please choose another ride.';
            }
            if ($freshRide->status !== 'open' || !$freshRide->departure_time->isFuture()) {
                return 'This ride is no longer available.';
            }

            $pickupPointId = (int) ($validated['pickup_point_id'] ?? $freshRide->origin_point_id);
            $hasStops = $freshRide->stops()->exists();
            $allowedPickup = $hasStops
                ? $freshRide->stops()->where('pickup_point_id', $pickupPointId)->exists()
                : $pickupPointId === (int) $freshRide->origin_point_id;
            if (!$allowedPickup) {
                return 'Select an approved pickup point on this ride.';
            }

            $freshRide->available_seats--;
            if ($freshRide->available_seats === 0) {
                $freshRide->status = 'full';
            }
            $freshRide->save();

            $booking = Booking::create([
                'ride_id' => $freshRide->id,
                'rider_id' => $freshUser->id,
                'pickup_point_id' => $pickupPointId,
                'seats_booked' => 1,
                'distance_km' => $freshRide->distance_km,
                'calculated_fare_share' => $freshRide->currentPerSeatCost(1),
                'status' => 'pending',
            ]);

            $fareCalculator->recalculateRideBookingShares($freshRide);
            $loyaltyService->applyBookingBenefit($freshUser, $freshRide, $booking, $validated['loyalty_benefit'] ?? 'auto');
            $loyaltyService->syncDiscountsOnRide($freshRide);

            return null;
        });

        if ($error !== null) {
            return back()->with('error', $error);
        }

        return redirect()->route('bookings.index')->with('success', 'Seat requested! Your non-profit cost share updates dynamically as passengers join.');
    }

    private function createRideInstance($user, $vehicle, FareCalculatorService $fareCalculator, RouteDistance $route, array $validated, array $stopPointIds, float $toll, string $departureTime, ?int $scheduleId = null, ?string $scheduleDate = null): Ride
    {
        $calc = $fareCalculator->calculate(
            (float) $route->distance_km,
            (float) $vehicle->fuel_efficiency_km_per_unit,
            (float) $vehicle->fuel_price_per_unit,
            $toll,
            1
        );
        $ride = Ride::create([
            'driver_id' => $user->id,
            'schedule_id' => $scheduleId,
            'schedule_date' => $scheduleDate,
            'vehicle_id' => $vehicle->id,
            'origin_point_id' => $validated['origin_point_id'],
            'destination_point_id' => $validated['destination_point_id'],
            'departure_time' => $departureTime,
            'total_seats' => $vehicle->seat_capacity,
            'available_seats' => $vehicle->seat_capacity,
            'same_gender_only' => $validated['same_gender_only'],
            'fare_method' => $validated['fare_method'],
            'price_per_seat' => $validated['fare_method'] === 'driver_price' ? $validated['price_per_seat'] : null,
            'distance_km' => $calc['distance_km'],
            'fuel_efficiency_snapshot' => $vehicle->fuel_efficiency_km_per_unit,
            'fuel_price_snapshot' => $vehicle->fuel_price_per_unit,
            'estimated_fuel_cost' => $calc['fuel_cost_bdt'],
            'toll_cost' => $calc['toll_cost_bdt'],
            'total_non_profit_cost' => $calc['total_non_profit_cost_bdt'],
            'vehicle_summary' => $vehicle->summary,
            'status' => 'open',
        ]);

        foreach (array_merge([(int) $validated['origin_point_id']], $stopPointIds) as $index => $pickupPointId) {
            RideStop::create([
                'ride_id' => $ride->id,
                'pickup_point_id' => $pickupPointId,
                'stop_order' => $index + 1,
            ]);
        }

        return $ride;
    }
}
