@extends('layouts.app')
@section('title', 'Rider Dashboard — Bracu Ride Share')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-0">Rider Dashboard</h3>
        <span class="text-muted small">
            {{ $user->name }} &bull; Home Area: {{ $user->home_area ?? 'Not set' }} &bull;
            <a href="{{ route('users.ratings', $user) }}" class="text-decoration-none">
                <i class="bi bi-star-fill text-warning"></i>
                {{ $user->ratingCount() > 0 ? number_format($user->averageRating(), 2) . ' (' . $user->ratingCount() . ')' : 'No ratings yet' }}
            </a>
        </span>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('safety.index') }}" class="btn btn-outline-success btn-sm"><i class="bi bi-shield-check me-1"></i>Safety Center</a>
        <a href="{{ route('buddies.index') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-people me-1"></i>Squad &amp; Buddies</a>
        <a href="{{ route('trust.index') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-patch-check me-1"></i>Trust &amp; Loyalty</a>
        <a href="{{ route('calculator.index') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-calculator me-1"></i>Estimate Fare</a>
        <a href="{{ route('rides.index') }}" class="btn btn-primary btn-sm">Browse All Rides</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3 h-100">
            <div class="small text-muted">Active / Completed Bookings</div>
            <div class="fs-4 fw-bold text-primary mt-1">{{ $activeBookingsCount }} <span class="fs-6 text-success fw-normal">/ {{ $completedTripsCount }} done</span></div>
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
            <div class="small text-muted">Ride Preference &amp; Safety</div>
            <div class="fw-semibold mt-1">{{ $user->same_gender_only ? 'Same-Gender Drivers Only' : 'All Verified Drivers' }}</div>
            <a href="{{ route('profile.edit') }}" class="small mt-auto pt-2">Update Preferences &rarr;</a>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3 h-100">
            <div class="small text-muted">Emergency Contact &amp; Ledger</div>
            @if($user->hasEmergencyContact())
                <div class="fw-semibold text-success mt-1"><i class="bi bi-check-circle-fill me-1"></i>{{ $user->emergency_contact_name }}</div>
                <div class="small text-muted">{{ $user->emergency_contact_phone }}</div>
            @else
                <div class="fw-semibold text-warning mt-1">Not Configured</div>
            @endif
            <div class="d-flex justify-content-between mt-auto pt-2 small">
                <a href="{{ route('safety.index') }}">Safety &rarr;</a>
                <a href="{{ route('fare-ledger.index') }}">Fare Ledger &rarr;</a>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">Upcoming Rides to BRACU</h5>
    <a href="{{ route('rides.index') }}" class="small text-decoration-none">See all available rides &rarr;</a>
</div>

<div class="row g-3">
    @forelse($availableRides as $ride)
        @php $isTrustedDriver = in_array($ride->driver_id, $trustedPeerIds ?? [], true); @endphp
        <div class="col-md-6">
            <div class="card p-3 h-100 d-flex flex-column {{ $isTrustedDriver ? 'border border-primary' : '' }}">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <h6 class="fw-bold mb-1">
                        {{ $ride->originPoint->name ?? 'Origin' }} &rarr; {{ $ride->destinationPoint->name ?? 'BRACU' }}
                        @if($isTrustedDriver)
                            <span class="badge bg-primary ms-1"><i class="bi bi-people-fill me-1"></i>Squad / Buddy</span>
                        @endif
                    </h6>
                    <span class="badge badge-nonprofit flex-shrink-0">{{ $ride->distance_km }} km</span>
                </div>
                <div class="small text-muted mb-2">
                    <i class="bi bi-clock me-1"></i>{{ $ride->departure_time->format('d M Y, h:i A') }}
                    @if($ride->same_gender_only)
                        <span class="badge bg-info text-dark ms-1">Same-Gender Only</span>
                    @endif
                </div>
                <div class="small mb-2">
                    <strong>Driver:</strong>
                    @if($ride->driver)
                        <a href="{{ route('users.ratings', $ride->driver) }}" class="fw-semibold text-decoration-none">{{ $ride->driver->name }}</a>
                        <span class="badge bg-light text-dark border ms-1">
                            <i class="bi bi-star-fill text-warning me-1"></i>{{ $ride->driver->ratingCount() > 0 ? number_format($ride->driver->averageRating(), 2) : 'New' }}
                        </span>
                        @if($ride->driver_verified || $ride->driver->isTrustedVerified())
                            <span class="badge bg-success ms-1"><i class="bi bi-patch-check-fill me-1"></i>Verified ({{ number_format($ride->driver->trust_score, 0) }})</span>
                        @else
                            <span class="badge bg-light text-dark border ms-1">Trust {{ number_format($ride->driver->trust_score, 0) }}</span>
                        @endif
                    @else
                        <strong>Driver</strong>
                    @endif
                    @if($ride->driver && !$user->canViewContactOf($ride->driver))
                        <span class="privacy-masked ms-1"><i class="bi bi-lock-fill"></i> Contact hidden until booked</span>
                    @endif
                </div>
                <div class="small mb-2">
                    <strong>Vehicle Plate:</strong> <code>{{ $ride->vehicle_plate }}</code>
                    <span class="text-muted">({{ $ride->vehicle_summary }})</span>
                </div>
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
                        <button type="button"
                                class="btn btn-primary btn-sm text-nowrap open-book-safety-modal"
                                data-ride-id="{{ $ride->id }}"
                                data-action="{{ route('rides.book', $ride) }}"
                                data-route="{{ $ride->originPoint->name }} → {{ $ride->destinationPoint->name }}"
                                data-time="{{ $ride->departure_time->format('d M Y, h:i A') }}"
                                data-driver="{{ $ride->driver->name ?? 'Driver' }}"
                                data-verified="{{ ($ride->driver_verified || ($ride->driver && $ride->driver->isTrustedVerified())) ? '1' : '0' }}"
                                data-plate="{{ $ride->vehicle_plate }}"
                                data-vehicle="{{ $ride->vehicle_summary }}"
                                data-share="৳{{ number_format($ride->currentPerSeatCost(1), 2) }}">
                            Review &amp; Request Seat
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-light border text-center">No matching upcoming rides right now.</div></div>
    @endforelse
</div>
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
                <div class="mb-2"><strong>Pickup Point:</strong> <span id="modalRidePickup"></span></div>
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
                    <input type="hidden" name="pickup_point_id" id="modalPickupInput">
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
        const pickupSelect = document.getElementById('dashboard-pickup-' + btn.dataset.rideId);
        document.getElementById('modalBookForm').action = btn.dataset.action;
        document.getElementById('modalPickupInput').value = pickupSelect ? pickupSelect.value : '';
        document.getElementById('modalRidePickup').textContent = pickupSelect && pickupSelect.selectedOptions[0]
            ? pickupSelect.selectedOptions[0].textContent
            : 'Origin Point';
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
