<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Area;
use App\Models\PickupPoint;
use App\Models\Ride;
use App\Models\RouteDistance;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        return match ($request->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'driver' => redirect()->route('driver.dashboard'),
            default => redirect()->route('rider.dashboard'),
        };
    }

    public function riderDashboard(Request $request)
    {
        $user = $request->user();
        $activeBookingsCount = Booking::where('rider_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->count();

        $availableRides = Ride::with(['driver', 'vehicle', 'originPoint', 'destinationPoint', 'stops.pickupPoint'])
            ->where('departure_time', '>', now())
            ->where('status', 'open')
            ->where('available_seats', '>', 0)
            ->when($user->same_gender_only, function ($query) use ($user) {
                $query->whereHas('driver', fn ($q) => $q->where('gender', $user->gender));
            })
            ->orderBy('departure_time')
            ->get()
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
            ->take(6)
            ->values();

        return view('dashboards.rider', compact('user', 'activeBookingsCount', 'availableRides'));
    }

    public function driverDashboard(Request $request)
    {
        $user = $request->user()->load('vehicle');
        $upcomingRides = Ride::with(['originPoint', 'destinationPoint', 'stops.pickupPoint', 'bookings.rider'])
            ->where('driver_id', $user->id)
            ->whereIn('status', ['open', 'full'])
            ->orderBy('departure_time')
            ->get();
        $pickupPoints = PickupPoint::where('is_campus_gate', false)->orderBy('area')->orderBy('name')->get();

        $pendingRequestsCount = Booking::whereHas('ride', fn ($q) => $q->where('driver_id', $user->id))
            ->where('status', 'pending')
            ->count();

        return view('dashboards.driver', compact('user', 'upcomingRides', 'pendingRequestsCount', 'pickupPoints'));
    }

    public function adminDashboard()
    {
        $pendingDrivers = User::with('vehicle')
            ->where('role', 'driver')
            ->where('driver_status', 'pending')
            ->latest()
            ->get();

        $allDrivers = User::with('vehicle')
            ->where('role', 'driver')
            ->latest()
            ->get();

        $stats = [
            'total_users' => User::count(),
            'pending_drivers' => $pendingDrivers->count(),
            'approved_drivers' => User::where('role', 'driver')->where('driver_status', 'approved')->count(),
            'pickup_points' => PickupPoint::count(),
            'route_pairs' => RouteDistance::count(),
            'active_rides' => Ride::where('departure_time', '>', now())->whereIn('status', ['open', 'full'])->count(),
        ];

        $areas = Area::orderBy('name')->get();
        $pickupPoints = PickupPoint::with('areaRecord')->orderBy('is_campus_gate')->orderBy('area')->get();
        $routeDistances = RouteDistance::with(['fromPoint', 'toPoint'])->orderBy('distance_km')->get();

        return view('dashboards.admin', compact('pendingDrivers', 'allDrivers', 'stats', 'areas', 'pickupPoints', 'routeDistances'));
    }
}
