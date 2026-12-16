@extends('layouts.app')
@section('title', 'Driver Dashboard — Bracu Ride Share')

@section('content')
<<<<<<< HEAD
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Driver Dashboard</h3>
        <span class="text-muted small">
            {{ $user->name }} • Student ID: {{ $user->student_id }} •
            <a href="{{ route('users.ratings', $user) }}" class="text-decoration-none">
                <i class="bi bi-star-fill text-warning"></i>
                {{ $user->ratingCount() > 0 ? number_format($user->averageRating(), 2) . ' (' . $user->ratingCount() . ')' : 'No ratings yet' }}
            </a>
        </span>
    </div>
    <div>
        @if($user->isApprovedDriver())
            <a href="{{ route('rides.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Post Non-Profit Ride</a>
        @endif
        <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary">Manage Vehicle & Fuel Profile</a>
=======
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-0">Driver Dashboard</h3>
        <span class="text-muted small">{{ $user->name }} • Student ID: {{ $user->student_id }}</span>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        @if($user->isApprovedDriver())
            <a href="{{ route('rides.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle me-1"></i>Post Non-Profit Ride</a>
        @endif
        <a href="{{ route('buddies.index') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-people me-1"></i>Squad &amp; Buddies</a>
        <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary btn-sm">Manage Vehicle &amp; Fuel Profile</a>
>>>>>>> origin/main
    </div>
</div>

@if($user->driver_status === 'pending')
    <div class="alert alert-warning">
        <i class="bi bi-hourglass-split me-2"></i>
        <strong>Application Pending Review:</strong> An administrator is reviewing your driving license (<code>{{ $user->license_number }}</code>) and vehicle details. You can post rides as soon as you are approved.
    </div>
@elseif($user->driver_status === 'rejected')
    <div class="alert alert-danger">
        <strong>Application Rejected:</strong> {{ $user->rejection_reason }}
    </div>
@endif

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3">
            <div class="small text-muted">Verification Status</div>
            <div class="fs-5 fw-bold text-capitalize {{ $user->isApprovedDriver() ? 'text-success' : 'text-warning' }}">
<<<<<<< HEAD
                {{ $user->driver_status }}
=======
                @if($user->isApprovedDriver())
                    <i class="bi bi-patch-check-fill me-1"></i>Verified
                @else
                    {{ $user->driver_status }}
                @endif
>>>>>>> origin/main
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
<<<<<<< HEAD
            <div class="small text-muted">Active Vehicle & Fuel Efficiency</div>
=======
            <div class="small text-muted">Active Vehicle &amp; Fuel Efficiency</div>
>>>>>>> origin/main
            @if($user->vehicle)
                <div class="fw-semibold">{{ $user->vehicle->summary }}</div>
                <div class="small text-muted">{{ $user->vehicle->seat_capacity }} seats • {{ $user->vehicle->fuel_efficiency_km_per_unit }} km/unit ({{ strtoupper($user->vehicle->fuel_type) }})</div>
            @else
                <div class="text-danger small">No vehicle configured</div>
            @endif
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="small text-muted">Pending Ride Requests</div>
            <div class="fs-4 fw-bold text-primary">{{ $pendingRequestsCount }}</div>
<<<<<<< HEAD
            <a href="{{ route('bookings.index') }}" class="small">Review in My Bookings →</a>
=======
            <a href="{{ route('bookings.index') }}" class="small">Review (Squad Priority) →</a>
>>>>>>> origin/main
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="small text-muted">Completed Rides</div>
            <div class="fs-4 fw-bold text-success">{{ $completedRidesCount }}</div>
            <a href="{{ route('bookings.index') }}" class="small">View History →</a>
        </div>
    </div>
</div>

<div class="card">
<<<<<<< HEAD
    <div class="card-header">Your Upcoming Posted Rides</div>
=======
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Your Upcoming Posted Rides</span>
        <span class="small text-muted"><i class="bi bi-bell-fill text-primary me-1"></i>Editing or cancelling notifies all confirmed riders immediately</span>
    </div>
>>>>>>> origin/main
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Route</th>
                    <th>Departure</th>
                    <th>Vehicle Snapshot</th>
<<<<<<< HEAD
                    <th>Distance & Non-Profit Cost</th>
                    <th>Seats Left</th>
=======
                    <th>Distance &amp; Non-Profit Cost</th>
                    <th>Seats Left</th>
                    <th>Manage</th>
>>>>>>> origin/main
                </tr>
            </thead>
            <tbody>
                @forelse($upcomingRides as $ride)
<<<<<<< HEAD
                    <tr>
                        <td><strong>{{ $ride->originPoint->name ?? 'Origin' }}</strong> → {{ $ride->destinationPoint->name ?? 'BRACU' }}</td>
=======
                    @php $confirmedRiders = $ride->bookings->where('status', 'confirmed')->count(); @endphp
                    <tr>
                        <td>
                            <strong>{{ $ride->originPoint->name ?? 'Origin' }}</strong> → {{ $ride->destinationPoint->name ?? 'BRACU' }}
                            @if($confirmedRiders > 0)
                                <div class="small text-success">{{ $confirmedRiders }} confirmed rider(s)</div>
                            @endif
                        </td>
>>>>>>> origin/main
                        <td>{{ $ride->departure_time->format('d M Y, h:i A') }}</td>
                        <td class="small">{{ $ride->vehicle_summary }}</td>
                        <td>
                            <div>{{ $ride->distance_km }} km • Total: <strong>৳{{ number_format($ride->total_non_profit_cost, 2) }}</strong></div>
                            <div class="small text-muted">Fuel: ৳{{ number_format($ride->estimated_fuel_cost, 2) }} + Toll: ৳{{ number_format($ride->toll_cost, 2) }}</div>
                        </td>
                        <td><span class="badge bg-primary">{{ $ride->available_seats }} / {{ $ride->total_seats }}</span></td>
<<<<<<< HEAD
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No upcoming rides posted yet.</td></tr>
=======
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="{{ route('rides.edit', $ride) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </a>
                                <form method="POST" action="{{ route('rides.cancel', $ride) }}"
                                      onsubmit="return confirm('Cancel this ride and immediately notify all confirmed riders?');">
                                    @csrf
                                    <input type="hidden" name="cancellation_reason" value="Driver cancelled upcoming ride.">
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-x-circle me-1"></i>Cancel
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No upcoming rides posted yet.</td></tr>
>>>>>>> origin/main
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
