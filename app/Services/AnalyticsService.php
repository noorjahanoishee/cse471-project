<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\PickupPoint;
use App\Models\Ride;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    public function getDashboardData(?string $startDate, ?string $endDate, ?string $area): array
    {
        $rideQuery = Ride::query()->join('pickup_points', 'rides.origin_point_id', '=', 'pickup_points.id');
        $bookingQuery = Booking::query()
            ->join('rides', 'bookings.ride_id', '=', 'rides.id')
            ->join('pickup_points', 'rides.origin_point_id', '=', 'pickup_points.id');

        if ($startDate) {
            $rideQuery->whereDate('rides.departure_time', '>=', $startDate);
            $bookingQuery->whereDate('bookings.created_at', '>=', $startDate);
        }
        if ($endDate) {
            $rideQuery->whereDate('rides.departure_time', '<=', $endDate);
            $bookingQuery->whereDate('bookings.created_at', '<=', $endDate);
        }
        if ($area) {
            $rideQuery->where('pickup_points.area', $area);
            $bookingQuery->where('pickup_points.area', $area);
        }

        $summary = [
            'total_users' => User::count(),
            'active_rides' => (clone $rideQuery)
                ->where('rides.departure_time', '>', now())
                ->whereIn('rides.status', ['open', 'full'])
                ->count(),
            'completed_trips' => (clone $bookingQuery)
                ->where('bookings.status', 'completed')
                ->count(),
            'approved_drivers' => User::where('role', 'driver')
                ->where('driver_status', 'approved')
                ->count(),
        ];

        $popularPickupPoints = (clone $rideQuery)
            ->select('pickup_points.name as point_name', 'pickup_points.area as area_name', DB::raw('COUNT(rides.id) as total'))
            ->groupBy('pickup_points.id', 'pickup_points.name', 'pickup_points.area')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        $peakHours = (clone $rideQuery)
            ->select(DB::raw("strftime('%H', rides.departure_time) as hour"), DB::raw('COUNT(rides.id) as total'))
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        $driverQuery = User::where('role', 'driver');
        if ($startDate) {
            $driverQuery->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $driverQuery->whereDate('created_at', '<=', $endDate);
        }

        $newDriversPerMonth = $driverQuery
            ->select(DB::raw("strftime('%Y-%m', created_at) as month"), DB::raw('COUNT(*) as total'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $areas = PickupPoint::select('area')->distinct()->orderBy('area')->pluck('area');

        return compact(
            'summary',
            'popularPickupPoints',
            'peakHours',
            'newDriversPerMonth',
            'areas'
        );
    }

    public function getExportRows(string $type, ?string $startDate, ?string $endDate, ?string $area): array
    {
        if ($type === 'new_drivers_per_month') {
            $query = User::where('role', 'driver');
            if ($startDate) {
                $query->whereDate('created_at', '>=', $startDate);
            }
            if ($endDate) {
                $query->whereDate('created_at', '<=', $endDate);
            }

            $rows = $query
                ->select(DB::raw("strftime('%Y-%m', created_at) as month"), DB::raw('COUNT(*) as total'))
                ->groupBy('month')
                ->orderBy('month')
                ->get();

            return [
                'headers' => ['Month', 'New Drivers'],
                'rows' => $rows->map(fn ($r) => [$r->month, $r->total])->toArray(),
            ];
        }

        $query = Ride::query()
            ->join('pickup_points', 'rides.origin_point_id', '=', 'pickup_points.id');

        if ($startDate) {
            $query->whereDate('rides.departure_time', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('rides.departure_time', '<=', $endDate);
        }
        if ($area) {
            $query->where('pickup_points.area', $area);
        }

        $rows = $query
            ->select('pickup_points.area', DB::raw('COUNT(rides.id) as total'))
            ->groupBy('pickup_points.area')
            ->orderByDesc('total')
            ->get();

        return [
            'headers' => ['Area', 'Total Rides'],
            'rows' => $rows->map(fn ($r) => [$r->area, $r->total])->toArray(),
        ];
    }
}
