<?php

namespace App\Http\Controllers;

use App\Models\Booking;
<<<<<<< HEAD
use App\Models\PickupPoint;
use App\Models\Rating;
use App\Models\Ride;
use App\Models\RouteDistance;
use App\Models\User;
=======
use App\Models\AdminActionLog;
use App\Models\Complaint;
use App\Models\PickupPoint;
use App\Models\Ride;
use App\Models\RouteDistance;
use App\Models\User;
use App\Services\CarpoolSquadService;
>>>>>>> origin/main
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

<<<<<<< HEAD
    public function riderDashboard(Request $request)
    {
        $user = $request->user();
=======
    public function riderDashboard(Request $request, CarpoolSquadService $squadService)
    {
        $user = $request->user();
        $trustedPeerIds = $squadService->getTrustedPeerUserIds($user);

>>>>>>> origin/main
        $activeBookingsCount = Booking::where('rider_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->count();

        $completedTripsCount = Booking::where('rider_id', $user->id)
            ->where('status', 'completed')
            ->count();

        $availableRides = Ride::with(['driver', 'vehicle', 'originPoint', 'destinationPoint'])
            ->where('departure_time', '>', now())
            ->where('status', 'open')
            ->where('available_seats', '>', 0)
            ->when($user->same_gender_only, function ($query) use ($user) {
                $query->whereHas('driver', fn ($q) => $q->where('gender', $user->gender));
            })
            ->orderBy('departure_time')
<<<<<<< HEAD
            ->take(6)
            ->get();
=======
            ->get()
            ->filter(fn ($ride) => !($ride->same_gender_only && $ride->driver->gender !== $user->gender))
            ->sortBy(fn ($ride) => [in_array($ride->driver_id, $trustedPeerIds, true) ? 0 : 1, $ride->departure_time->timestamp])
            ->take(6)
            ->values();
>>>>>>> origin/main

        return view('dashboards.rider', compact(
            'user',
            'activeBookingsCount',
            'completedTripsCount',
<<<<<<< HEAD
            'availableRides'
=======
            'availableRides',
            'trustedPeerIds'
>>>>>>> origin/main
        ));
    }

    public function driverDashboard(Request $request)
    {
        $user = $request->user()->load('vehicle');
        $upcomingRides = Ride::with(['originPoint', 'destinationPoint', 'bookings.rider'])
            ->where('driver_id', $user->id)
            ->where('departure_time', '>', now())
<<<<<<< HEAD
=======
            ->whereIn('status', ['open', 'full'])
>>>>>>> origin/main
            ->orderBy('departure_time')
            ->get();

        $completedRidesCount = Ride::where('driver_id', $user->id)
            ->where('status', 'completed')
            ->count();

        $pendingRequestsCount = Booking::whereHas('ride', fn ($q) => $q->where('driver_id', $user->id))
            ->where('status', 'pending')
            ->count();

        return view('dashboards.driver', compact(
            'user',
            'upcomingRides',
            'completedRidesCount',
            'pendingRequestsCount'
        ));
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

<<<<<<< HEAD
        $flaggedRatings = Rating::with(['rater', 'ratee', 'booking.ride.originPoint', 'booking.ride.destinationPoint'])
            ->where('moderation_status', 'flagged')
            ->latest()
            ->get();

=======
>>>>>>> origin/main
        $stats = [
            'total_users' => User::count(),
            'pending_drivers' => $pendingDrivers->count(),
            'approved_drivers' => User::where('role', 'driver')->where('driver_status', 'approved')->count(),
            'pickup_points' => PickupPoint::count(),
            'route_pairs' => RouteDistance::count(),
            'active_rides' => Ride::where('departure_time', '>', now())->whereIn('status', ['open', 'full'])->count(),
            'completed_trips' => Booking::where('status', 'completed')->count(),
<<<<<<< HEAD
            'flagged_ratings' => $flaggedRatings->count(),
=======
            'pending_complaints' => Complaint::where('status', 'pending')->count(),
            'logged_admin_actions' => AdminActionLog::count(),
>>>>>>> origin/main
        ];

        $pickupPoints = PickupPoint::orderBy('is_campus_gate')->orderBy('area')->get();
        $routeDistances = RouteDistance::with(['fromPoint', 'toPoint'])->orderBy('distance_km')->get();

        return view('dashboards.admin', compact(
            'pendingDrivers',
            'allDrivers',
            'stats',
            'pickupPoints',
<<<<<<< HEAD
            'routeDistances',
            'flaggedRatings'
=======
            'routeDistances'
>>>>>>> origin/main
        ));
    }
}
