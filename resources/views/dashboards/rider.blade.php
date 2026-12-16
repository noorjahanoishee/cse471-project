@extends('layouts.app')
@section('title', 'Rider Dashboard — Bracu Ride Share')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Rider Dashboard</h3>
        <span class="text-muted small">
            {{ $user->name }} • Home Area: {{ $user->home_area ?? 'Not set' }} •
            <a href="{{ route('users.ratings', $user) }}" class="text-decoration-none">
                <i class="bi bi-star-fill text-warning"></i>
                {{ $user->ratingCount() > 0 ? number_format($user->averageRating(), 2) . ' (' . $user->ratingCount() . ')' : 'No ratings yet' }}
            </a>
        </span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('calculator.index') }}" class="btn btn-outline-primary"><i class="bi bi-calculator me-1"></i>Estimate Fare</a>
        <a href="{{ route('rides.index') }}" class="btn btn-primary">Browse All Rides</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card p-3"><div class="small text-muted">Active Bookings</div><div class="fs-4 fw-bold text-primary">{{ $activeBookingsCount }}</div><a href="{{ route('bookings.index') }}" class="small">View Current & Past →</a></div></div>
    <div class="col-md-3"><div class="card p-3"><div class="small text-muted">Completed Trips</div><div class="fs-4 fw-bold text-success">{{ $completedTripsCount }}</div><a href="{{ route('bookings.index') }}" class="small">Trip History →</a></div></div>
    <div class="col-md-3"><div class="card p-3"><div class="small text-muted">Ride Preference</div><div class="fw-semibold">{{ $user->same_gender_only ? 'Same-Gender Drivers Only' : 'All Verified Drivers' }}</div><a href="{{ route('profile.edit') }}" class="small">Update Preferences →</a></div></div>
    <div class="col-md-3"><div class="card p-3"><div class="small text-muted">Pricing Model</div><div class="fw-semibold text-success">100% Non-Profit Cost Sharing</div><div class="small text-muted">Fuel + Toll split evenly</div></div></div>
</div>

<h5 class="fw-bold mb-3">Upcoming Rides to BRACU</h5>
<div class="row g-3">
    @forelse($availableRides as $ride)
        <div class="col-md-6">
            <div class="card p-3 h-100">
                <div class="d-flex justify-content-between">
                    <h6 class="fw-bold mb-1">{{ $ride->originPoint->name ?? 'Origin' }} → {{ $ride->destinationPoint->name ?? 'BRACU' }}</h6>
                    <span class="badge badge-nonprofit">{{ $ride->distance_km }} km</span>
                </div>
                <div class="small text-muted mb-2">
                    <i class="bi bi-clock me-1"></i>{{ $ride->departure_time->format('d M Y, h:i A') }} •
                    Driver:
                    @if($ride->driver)
                        <a href="{{ route('users.ratings', $ride->driver) }}" class="fw-semibold text-decoration-none">{{ $ride->driver->name }}</a>
                        <span class="badge bg-light text-dark border ms-1">
                            <i class="bi bi-star-fill text-warning me-1"></i>{{ $ride->driver->ratingCount() > 0 ? number_format($ride->driver->averageRating(), 2) : 'New' }}
                        </span>
                    @else
                        <strong>Driver</strong>
                    @endif
                    @if($ride->driver && !$user->canViewContactOf($ride->driver))
                        <span class="privacy-masked ms-1"><i class="bi bi-lock-fill"></i> Contact hidden until booked</span>
                    @endif
                </div>
                <div class="small mb-2">{{ $ride->vehicle_summary }}</div>
                <div class="p-2 bg-light rounded small mb-3">
                    Total Trip Cost: <strong>৳{{ number_format($ride->total_non_profit_cost, 2) }}</strong>
                    (Fuel ৳{{ number_format($ride->estimated_fuel_cost, 2) }} + Toll ৳{{ number_format($ride->toll_cost, 2) }})<br>
                    Your Estimated Share: <strong class="text-success">৳{{ number_format($ride->currentPerSeatCost(1), 2) }}</strong>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-auto">
                    <span class="badge bg-info text-dark">{{ $ride->available_seats }} seat(s) left</span>
                    <form method="POST" action="{{ route('rides.book', $ride) }}">
                        @csrf
                        <button class="btn btn-primary btn-sm">Request Seat</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-light border text-center">No matching upcoming rides right now.</div></div>
    @endforelse
</div>
@endsection
