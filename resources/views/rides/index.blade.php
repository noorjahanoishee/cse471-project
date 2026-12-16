@extends('layouts.app')
@section('title', 'Available Rides — Bracu Ride Share')

@section('content')
<<<<<<< HEAD
<h3 class="fw-bold mb-3">Available Campus Rides</h3>
=======
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-0">Available Campus Rides</h3>
        <small class="text-muted">Every ride shows the driver's verified status and vehicle plate before booking. Trusted Buddy &amp; Squad rides appear first.</small>
    </div>
    @if($user->same_gender_only)
        <span class="badge bg-info text-dark"><i class="bi bi-gender-ambiguous me-1"></i>Same-Gender-Only Filter Active</span>
    @endif
</div>
>>>>>>> origin/main

<form method="GET" class="card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small">Pickup Point</label>
            <select name="origin_point_id" class="form-select form-select-sm">
                <option value="">All Pickup Points</option>
                @foreach($pickupPoints as $p)
                    <option value="{{ $p->id }}" @selected(request('origin_point_id') == $p->id)>{{ $p->display_label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label small">Destination</label>
            <select name="destination_point_id" class="form-select form-select-sm">
                <option value="">All Destinations</option>
                @foreach($pickupPoints as $p)
                    <option value="{{ $p->id }}" @selected(request('destination_point_id') == $p->id)>{{ $p->display_label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button class="btn btn-primary btn-sm">Filter Rides</button>
            <a href="{{ route('rides.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </div>
    </div>
</form>

<div class="row g-3">
    @forelse($rides as $ride)
<<<<<<< HEAD
        <div class="col-md-6">
            <div class="card p-3 h-100">
                <div class="d-flex justify-content-between">
                    <h6 class="fw-bold">{{ $ride->originPoint->name }} → {{ $ride->destinationPoint->name }}</h6>
=======
        @php $isTrustedDriver = in_array($ride->driver_id, $trustedPeerIds ?? [], true); @endphp
        <div class="col-md-6">
            <div class="card p-3 h-100 {{ $isTrustedDriver ? 'border border-primary' : '' }}">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <h6 class="fw-bold">
                        {{ $ride->originPoint->name }} → {{ $ride->destinationPoint->name }}
                        @if($isTrustedDriver)
                            <span class="badge bg-primary ms-1"><i class="bi bi-people-fill me-1"></i>Squad / Buddy</span>
                        @endif
                    </h6>
>>>>>>> origin/main
                    <span class="badge badge-nonprofit">{{ $ride->distance_km }} km</span>
                </div>
                <div class="small text-muted mb-2">
                    <i class="bi bi-calendar-event me-1"></i>{{ $ride->departure_time->format('d M Y, h:i A') }}
                    @if($ride->same_gender_only)
                        <span class="badge bg-info text-dark ms-1">Same-Gender Only</span>
                    @endif
                </div>
                <div class="small mb-2">
<<<<<<< HEAD
                    <strong>Driver:</strong>
                    <a href="{{ route('users.ratings', $ride->driver) }}" class="text-decoration-none fw-semibold">{{ $ride->driver->name }}</a>
                    @php $dAvg = $ride->driver->averageRating(); $dCount = $ride->driver->ratingCount(); @endphp
                    <span class="badge bg-light text-dark border ms-1">
                        <i class="bi bi-star-fill text-warning me-1"></i>{{ $dCount > 0 ? number_format($dAvg, 2) . " ({$dCount})" : 'New' }}
                    </span>
=======
                    <strong>Driver:</strong> {{ $ride->driver->name }}
                    @if($ride->driver_verified)
                        <span class="badge bg-success ms-1"><i class="bi bi-patch-check-fill me-1"></i>Verified Driver</span>
                    @else
                        <span class="badge bg-secondary ms-1">Unverified</span>
                    @endif
>>>>>>> origin/main
                    @if($user->canViewContactOf($ride->driver))
                        <span class="text-success ms-1">({{ $ride->driver->phone }})</span>
                    @else
                        <span class="privacy-masked ms-1"><i class="bi bi-lock-fill"></i> Contact private until booked</span>
                    @endif
                    <br>
<<<<<<< HEAD
                    <strong>Vehicle:</strong> {{ $ride->vehicle_summary }}
=======
                    <strong>Vehicle Plate:</strong> <code>{{ $ride->vehicle_plate }}</code>
                    <span class="text-muted">({{ $ride->vehicle_summary }})</span>
>>>>>>> origin/main
                </div>
                <div class="p-2 bg-light rounded small mb-3">
                    Fuel ({{ $ride->fuel_efficiency_snapshot }} km/unit): <strong>৳{{ number_format($ride->estimated_fuel_cost, 2) }}</strong> +
                    Toll: <strong>৳{{ number_format($ride->toll_cost, 2) }}</strong> =
                    Total <strong>৳{{ number_format($ride->total_non_profit_cost, 2) }}</strong><br>
                    Estimated Share if you join: <strong class="text-success">৳{{ number_format($ride->currentPerSeatCost(1), 2) }}</strong>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-auto">
                    <span class="badge bg-primary">{{ $ride->available_seats }} / {{ $ride->total_seats }} seats open</span>
                    @if($user->isRider())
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
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-light border text-center">No open rides match your criteria.</div></div>
    @endforelse
</div>
<<<<<<< HEAD
@endsection
=======

{{-- Module 3 Feature 4: Pre-Booking Safety Verification Modal --}}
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
