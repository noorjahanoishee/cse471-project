@extends('layouts.app')
@section('title', 'Rider Dashboard — Bracu Ride Share')

@section('content')
<<<<<<< HEAD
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
=======
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-0">Rider Dashboard</h3>
        <span class="text-muted small">{{ $user->name }} • Home Area: {{ $user->home_area ?? 'Not set' }}</span>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('safety.index') }}" class="btn btn-outline-success btn-sm"><i class="bi bi-shield-check me-1"></i>Safety Center</a>
        <a href="{{ route('buddies.index') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-people me-1"></i>Squad &amp; Buddies</a>
        <a href="{{ route('calculator.index') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-calculator me-1"></i>Estimate Fare</a>
        <a href="{{ route('rides.index') }}" class="btn btn-primary btn-sm">Browse All Rides</a>
>>>>>>> origin/main
    </div>
</div>

<div class="row g-3 mb-4">
<<<<<<< HEAD
    <div class="col-md-3"><div class="card p-3"><div class="small text-muted">Active Bookings</div><div class="fs-4 fw-bold text-primary">{{ $activeBookingsCount }}</div><a href="{{ route('bookings.index') }}" class="small">View Current & Past →</a></div></div>
    <div class="col-md-3"><div class="card p-3"><div class="small text-muted">Completed Trips</div><div class="fs-4 fw-bold text-success">{{ $completedTripsCount }}</div><a href="{{ route('bookings.index') }}" class="small">Trip History →</a></div></div>
    <div class="col-md-3"><div class="card p-3"><div class="small text-muted">Ride Preference</div><div class="fw-semibold">{{ $user->same_gender_only ? 'Same-Gender Drivers Only' : 'All Verified Drivers' }}</div><a href="{{ route('profile.edit') }}" class="small">Update Preferences →</a></div></div>
    <div class="col-md-3"><div class="card p-3"><div class="small text-muted">Pricing Model</div><div class="fw-semibold text-success">100% Non-Profit Cost Sharing</div><div class="small text-muted">Fuel + Toll split evenly</div></div></div>
=======
    <div class="col-md-3"><div class="card p-3"><div class="small text-muted">Active Bookings</div><div class="fs-4 fw-bold text-primary">{{ $activeBookingsCount }}</div><a href="{{ route('bookings.index') }}" class="small">View Current &amp; Past →</a></div></div>
    <div class="col-md-3"><div class="card p-3"><div class="small text-muted">Completed Trips</div><div class="fs-4 fw-bold text-success">{{ $completedTripsCount }}</div><a href="{{ route('bookings.index') }}" class="small">Trip History →</a></div></div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="small text-muted">Ride Preference</div>
            <div class="fw-semibold">{{ $user->same_gender_only ? 'Same-Gender Drivers Only' : 'All Verified Drivers' }}</div>
            <a href="{{ route('safety.index') }}" class="small">Update Safety Prefs →</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="small text-muted">Emergency Contact</div>
            @if($user->hasEmergencyContact())
                <div class="fw-semibold text-success"><i class="bi bi-check-circle-fill me-1"></i>{{ $user->emergency_contact_name }}</div>
                <div class="small text-muted">{{ $user->emergency_contact_phone }} • <a href="{{ route('safety.index') }}">Share Trip →</a></div>
            @else
                <div class="fw-semibold text-warning">Not Configured</div>
                <a href="{{ route('safety.index') }}" class="small">Add Emergency Contact →</a>
            @endif
        </div>
    </div>
>>>>>>> origin/main
</div>

<h5 class="fw-bold mb-3">Upcoming Rides to BRACU</h5>
<div class="row g-3">
    @forelse($availableRides as $ride)
<<<<<<< HEAD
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
=======
        @php $isTrustedDriver = in_array($ride->driver_id, $trustedPeerIds ?? [], true); @endphp
        <div class="col-md-6">
            <div class="card p-3 h-100 {{ $isTrustedDriver ? 'border border-primary' : '' }}">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <h6 class="fw-bold mb-1">
                        {{ $ride->originPoint->name ?? 'Origin' }} → {{ $ride->destinationPoint->name ?? 'BRACU' }}
                        @if($isTrustedDriver)
                            <span class="badge bg-primary ms-1"><i class="bi bi-people-fill me-1"></i>Squad / Buddy</span>
                        @endif
                    </h6>
                    <span class="badge badge-nonprofit">{{ $ride->distance_km }} km</span>
                </div>
                <div class="small text-muted mb-2">
                    <i class="bi bi-clock me-1"></i>{{ $ride->departure_time->format('d M Y, h:i A') }}
                    @if($ride->same_gender_only)
                        <span class="badge bg-info text-dark ms-1">Same-Gender Only</span>
                    @endif
                </div>
                <div class="small mb-2">
                    <strong>Driver:</strong> {{ $ride->driver->name ?? 'Driver' }}
                    @if($ride->driver_verified)
                        <span class="badge bg-success ms-1"><i class="bi bi-patch-check-fill me-1"></i>Verified Driver</span>
                    @else
                        <span class="badge bg-secondary ms-1">Unverified</span>
>>>>>>> origin/main
                    @endif
                    @if($ride->driver && !$user->canViewContactOf($ride->driver))
                        <span class="privacy-masked ms-1"><i class="bi bi-lock-fill"></i> Contact hidden until booked</span>
                    @endif
                </div>
<<<<<<< HEAD
                <div class="small mb-2">{{ $ride->vehicle_summary }}</div>
=======
                <div class="small mb-2">
                    <strong>Vehicle Plate:</strong> <code>{{ $ride->vehicle_plate }}</code>
                    <span class="text-muted">({{ $ride->vehicle_summary }})</span>
                </div>
>>>>>>> origin/main
                <div class="p-2 bg-light rounded small mb-3">
                    Total Trip Cost: <strong>৳{{ number_format($ride->total_non_profit_cost, 2) }}</strong>
                    (Fuel ৳{{ number_format($ride->estimated_fuel_cost, 2) }} + Toll ৳{{ number_format($ride->toll_cost, 2) }})<br>
                    Your Estimated Share: <strong class="text-success">৳{{ number_format($ride->currentPerSeatCost(1), 2) }}</strong>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-auto">
                    <span class="badge bg-info text-dark">{{ $ride->available_seats }} seat(s) left</span>
<<<<<<< HEAD
                    <form method="POST" action="{{ route('rides.book', $ride) }}">
                        @csrf
                        <button class="btn btn-primary btn-sm">Request Seat</button>
                    </form>
=======
                    <button type="button"
                            class="btn btn-primary btn-sm open-book-safety-modal"
                            data-action="{{ route('rides.book', $ride) }}"
                            data-route="{{ $ride->originPoint->name }} → {{ $ride->destinationPoint->name }}"
                            data-time="{{ $ride->departure_time->format('d M Y, h:i A') }}"
                            data-driver="{{ $ride->driver->name }}"
                            data-verified="{{ $ride->driver_verified ? '1' : '0' }}"
                            data-plate="{{ $ride->vehicle_plate }}"
                            data-vehicle="{{ $ride->vehicle_summary }}"
                            data-share="৳{{ number_format($ride->currentPerSeatCost(1), 2) }}">
                        Review &amp; Request Seat
                    </button>
>>>>>>> origin/main
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-light border text-center">No matching upcoming rides right now.</div></div>
    @endforelse
</div>
<<<<<<< HEAD
@endsection
=======

{{-- Module 3 Feature 4: Pre-Booking Driver Verification & Vehicle Plate Confirmation Modal --}}
<div class="modal fade" id="bookSafetyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold"><i class="bi bi-shield-check text-success me-2"></i>Verify Driver &amp; Vehicle Before Booking</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small">
                <div class="mb-2"><strong>Route:</strong> <span id="modalRideRoute"></span></div>
                <div class="mb-2"><strong>Departure:</strong> <span id="modalRideTime"></span></div>
                <div class="p-3 bg-light rounded border mb-2">
                    <div class="mb-1">
                        <strong>Driver:</strong> <span id="modalRideDriver"></span>
                        <span id="modalDriverVerifiedBadge" class="badge bg-success ms-1"><i class="bi bi-patch-check-fill me-1"></i>Verified BRACU Driver</span>
                    </div>
                    <div class="mb-1"><strong>Vehicle Plate:</strong> <code id="modalVehiclePlate" class="fs-6"></code></div>
                    <div class="text-muted" id="modalVehicleSummary"></div>
                </div>
                <div><strong>Estimated Non-Profit Share:</strong> <strong class="text-success" id="modalRideShare"></strong></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <form id="modalBookForm" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-check-circle me-1"></i>Confirm Seat Request</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.open-book-safety-modal').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('modalBookForm').action = btn.dataset.action;
        document.getElementById('modalRideRoute').textContent = btn.dataset.route;
        document.getElementById('modalRideTime').textContent = btn.dataset.time;
        document.getElementById('modalRideDriver').textContent = btn.dataset.driver;
        document.getElementById('modalVehiclePlate').textContent = btn.dataset.plate;
        document.getElementById('modalVehicleSummary').textContent = btn.dataset.vehicle;
        document.getElementById('modalRideShare').textContent = btn.dataset.share;

        const badge = document.getElementById('modalDriverVerifiedBadge');
        if (btn.dataset.verified === '1') {
            badge.className = 'badge bg-success ms-1';
            badge.innerHTML = '<i class="bi bi-patch-check-fill me-1"></i>Verified BRACU Driver';
        } else {
            badge.className = 'badge bg-warning text-dark ms-1';
            badge.textContent = 'Unverified Driver';
        }

        bootstrap.Modal.getOrCreateInstance(document.getElementById('bookSafetyModal')).show();
    });
});
</script>
@endpush
>>>>>>> origin/main
