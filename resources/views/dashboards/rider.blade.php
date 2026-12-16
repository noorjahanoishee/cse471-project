@extends('layouts.app')
@section('title', 'Rider Dashboard — Bracu Ride Share')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-0">Rider Dashboard</h3>
        <span class="text-muted small">{{ $user->name }} &bull; Home Area: {{ $user->home_area }}</span>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('trust.index') }}" class="btn btn-outline-primary"><i class="bi bi-shield-check me-1"></i>Trust &amp; Loyalty</a>
        <a href="{{ route('calculator.index') }}" class="btn btn-outline-primary"><i class="bi bi-calculator me-1"></i>Estimate Fare</a>
        <a href="{{ route('rides.index') }}" class="btn btn-primary">Browse All Rides</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3 h-100">
            <div class="small text-muted">Active Bookings</div>
            <div class="fs-4 fw-bold text-primary mt-1">{{ $activeBookingsCount }}</div>
            <a href="{{ route('bookings.index') }}" class="small mt-auto pt-2">View Current &amp; Past &rarr;</a>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3 h-100">
            <div class="small text-muted">Trust &amp; Cashback</div>
            <div class="fw-semibold mt-1">
                Score {{ number_format($user->trust_score, 1) }}/100 &bull;
                <span class="text-success">৳{{ number_format($user->loyalty_cashback_balance, 2) }}</span>
            </div>
            <div class="small text-muted">{{ $user->isLoyalClient() ? 'Loyal Client (' . ucfirst($user->loyalty_preference) . ')' : 'Complete 3+ trips to unlock rewards' }}</div>
            <a href="{{ route('trust.index') }}" class="small mt-auto pt-2">Manage Rewards &rarr;</a>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3 h-100">
            <div class="small text-muted">Ride Preference</div>
            <div class="fw-semibold mt-1">{{ $user->same_gender_only ? 'Same-Gender Drivers Only' : 'All Verified Drivers' }}</div>
            <a href="{{ route('profile.edit') }}" class="small mt-auto pt-2">Update Preferences &rarr;</a>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3 h-100">
            <div class="small text-muted">Pricing Model</div>
            <div class="fw-semibold text-success mt-1">100% Non-Profit Cost Sharing</div>
            <div class="small text-muted">Fuel + Toll split evenly</div>
            <a href="{{ route('fare-ledger.index') }}" class="small mt-auto pt-2">View Fare Ledger &rarr;</a>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">Upcoming Rides to BRACU</h5>
    <a href="{{ route('rides.index') }}" class="small text-decoration-none">See all available rides &rarr;</a>
</div>

<div class="row g-3">
    @forelse($availableRides as $ride)
        <div class="col-md-6">
            <div class="card p-3 h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <h6 class="fw-bold mb-1">{{ $ride->originPoint->name }} &rarr; {{ $ride->destinationPoint->name }}</h6>
                    <span class="badge badge-nonprofit flex-shrink-0">{{ $ride->distance_km }} km</span>
                </div>
                <div class="small text-muted mb-2">
                    <i class="bi bi-clock me-1"></i>{{ $ride->departure_time->format('d M Y, h:i A') }} &bull;
                    Driver: <strong>{{ $ride->driver->name }}</strong>
                    @if($ride->driver->isTrustedVerified())
                        <span class="badge bg-success ms-1"><i class="bi bi-patch-check-fill me-1"></i>Verified</span>
                    @else
                        <span class="badge bg-light text-dark border ms-1">Trust {{ number_format($ride->driver->trust_score, 0) }}</span>
                    @endif
                    @if(!$user->canViewContactOf($ride->driver))
                        <span class="privacy-masked ms-1"><i class="bi bi-lock-fill"></i> Contact hidden until booked</span>
                    @endif
                </div>
                <div class="small mb-2">{{ $ride->vehicle_summary }}</div>
                <div class="p-2 bg-light rounded small mb-3">
                    @if($ride->fare_method === 'driver_price')
                        Driver-defined price per seat: <strong class="text-success">৳{{ number_format($ride->price_per_seat, 2) }}</strong>
                    @else
                        Total Trip Cost: <strong>৳{{ number_format($ride->total_non_profit_cost, 2) }}</strong>
                        (Fuel ৳{{ number_format($ride->estimated_fuel_cost, 2) }} + Toll ৳{{ number_format($ride->toll_cost, 2) }})<br>
                        Your Estimated Share: <strong class="text-success">৳{{ number_format($ride->currentPerSeatCost(1), 2) }}</strong>
                    @endif
                </div>
                <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mt-auto pt-2 border-top">
                    <span class="badge bg-info text-dark">{{ $ride->available_seats }} seat(s) left</span>
                    <form method="POST" action="{{ route('rides.book', $ride) }}" class="d-flex flex-wrap align-items-end gap-2">
                        @csrf
                        <div>
                            <label class="form-label small mb-1" for="dashboard-pickup-{{ $ride->id }}">Pickup point</label>
                            <select class="form-select form-select-sm" name="pickup_point_id" id="dashboard-pickup-{{ $ride->id }}" required>
                                @forelse($ride->stops as $stop)
                                    <option value="{{ $stop->pickup_point_id }}">{{ $stop->pickupPoint->display_label }}</option>
                                @empty
                                    <option value="{{ $ride->origin_point_id }}">{{ $ride->originPoint->display_label }}</option>
                                @endforelse
                            </select>
                        </div>
                        <button class="btn btn-primary btn-sm text-nowrap">Request Seat</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-light border text-center">No matching upcoming rides right now.</div></div>
    @endforelse
</div>
@endsection
