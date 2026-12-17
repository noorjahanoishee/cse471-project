@extends('layouts.app')
@section('title', 'Driver Dashboard — Bracu Ride Share')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-0">Driver Dashboard</h3>
        <span class="text-muted small">
            {{ $user->name }} &bull; Student ID: {{ $user->student_id }} &bull;
            <a href="{{ route('users.ratings', $user) }}" class="text-decoration-none">
                <i class="bi bi-star-fill text-warning"></i>
                {{ $user->ratingCount() > 0 ? number_format($user->averageRating(), 2) . ' (' . $user->ratingCount() . ')' : 'No ratings yet' }}
            </a>
        </span>
    </div>
    <div class="d-flex flex-wrap gap-2">
        @if($user->isApprovedDriver())
            <a href="{{ route('rides.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle me-1"></i>Post Non-Profit Ride</a>
        @endif
        <a href="{{ route('buddies.index') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-people me-1"></i>Squad &amp; Buddies</a>
        <a href="{{ route('trust.index') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-shield-check me-1"></i>Trust &amp; Loyalty</a>
        <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary btn-sm">Profile &amp; Vehicle</a>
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
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3 h-100">
            <div class="small text-muted">Verification &amp; Trust</div>
            <div class="fs-5 fw-bold text-capitalize {{ $user->isApprovedDriver() ? 'text-success' : 'text-warning' }} mt-1">
                {{ $user->driver_status }}
                @if($user->isTrustedVerified())
                    <span class="badge bg-success ms-1"><i class="bi bi-patch-check-fill me-1"></i>Verified Trusted</span>
                @endif
            </div>
            <div class="small text-muted mt-1">Trust Score: <strong>{{ number_format($user->trust_score, 1) }}</strong> / 100</div>
            <a href="{{ route('trust.index') }}" class="small mt-auto pt-2">View Trust &amp; Badge &rarr;</a>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3 h-100">
            <div class="small text-muted">Active Vehicle &amp; Fuel</div>
            @if($user->vehicle)
                <div class="fw-semibold mt-1">{{ $user->vehicle->summary }}</div>
                <div class="small text-muted">{{ $user->vehicle->seat_capacity }} seats &bull; {{ $user->vehicle->fuel_efficiency_km_per_unit }} km/unit ({{ strtoupper($user->vehicle->fuel_type) }})</div>
            @else
                <div class="text-danger small mt-1">No vehicle configured</div>
            @endif
            <a href="{{ route('profile.edit') }}" class="small mt-auto pt-2">Manage Vehicle &rarr;</a>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3 h-100">
            <div class="small text-muted">Pending Ride Requests</div>
            <div class="fs-4 fw-bold text-primary mt-1">{{ $pendingRequestsCount }}</div>
            <a href="{{ route('bookings.index') }}" class="small mt-auto pt-2">Review (Squad Priority) &rarr;</a>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3 h-100">
            <div class="small text-muted">Active / Completed Rides</div>
            <div class="fs-4 fw-bold text-success mt-1">{{ $upcomingRides->count() }} <span class="fs-6 text-muted fw-normal">/ {{ $completedRidesCount }} done</span></div>
            <a href="{{ route('fare-ledger.index') }}" class="small mt-auto pt-2">View Monthly Fare Ledger &rarr;</a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="bi bi-car-front me-2 text-primary"></i>Your Active Posted Rides <span class="badge bg-light text-dark border ms-1">{{ $upcomingRides->count() }}</span></span>
        <span class="small text-muted"><i class="bi bi-bell-fill text-primary me-1"></i>Editing or cancelling notifies all confirmed riders immediately</span>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Route &amp; Stops</th>
                    <th>Departure</th>
                    <th>Vehicle Snapshot</th>
                    <th>Distance &amp; Non-Profit Cost</th>
                    <th>Seats Left</th>
                    <th>Manage</th>
                </tr>
            </thead>
            <tbody>
                @forelse($upcomingRides as $ride)
                    @php $confirmedRiders = $ride->bookings->where('status', 'confirmed')->count(); @endphp
                    <tr>
                        <td>
                            <strong>{{ $ride->originPoint->name ?? 'Origin' }}</strong> &rarr; {{ $ride->destinationPoint->name ?? 'BRACU' }}
                            @if($ride->stops->count() > 1)
                                <div class="small text-muted">Stops: {{ $ride->stops->map(fn ($s) => $s->pickupPoint->name)->implode(' → ') }}</div>
                            @endif
                            @if($confirmedRiders > 0)
                                <div class="small text-success">{{ $confirmedRiders }} confirmed rider(s)</div>
                            @endif
                        </td>
                        <td>{{ $ride->departure_time->format('d M Y, h:i A') }}</td>
                        <td class="small">{{ $ride->vehicle_summary }}</td>
                        <td>
                            <div>{{ $ride->distance_km }} km &bull; Total: <strong>৳{{ number_format($ride->total_non_profit_cost, 2) }}</strong></div>
                            <div class="small text-muted">Fuel: ৳{{ number_format($ride->estimated_fuel_cost, 2) }} + Toll: ৳{{ number_format($ride->toll_cost, 2) }}</div>
                            <div class="small">{{ $ride->fare_method === 'driver_price' ? 'Driver price: ৳' . number_format($ride->price_per_seat, 2) . '/seat' : 'Equal split' }}</div>
                        </td>
                        <td><span class="badge bg-primary">{{ $ride->available_seats }} / {{ $ride->total_seats }}</span></td>
                        <td>
                            <div class="d-flex flex-wrap gap-1 mb-1">
                                <a href="{{ route('rides.edit', $ride) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </a>
                                <form method="POST" action="{{ route('rides.cancel', $ride) }}"
                                      onsubmit="return confirm('Cancel this ride and immediately notify all confirmed riders?')">
                                    @csrf
                                    <input type="hidden" name="cancellation_reason" value="Driver cancelled upcoming ride.">
                                    <button type="submit" class="btn btn-outline-danger btn-sm text-nowrap">Cancel ride</button>
                                </form>
                                @if($ride->departure_time->lte(now()))
                                    <form method="POST" action="{{ route('rides.complete', $ride) }}" onsubmit="return confirm('Mark this ride complete?')">
                                        @csrf
                                        <button class="btn btn-success btn-sm text-nowrap">Complete ride</button>
                                    </form>
                                @endif
                            </div>
                            <details>
                                <summary class="small text-primary" style="cursor: pointer;">Quick inline edit</summary>
                                <form method="POST" action="{{ route('rides.update', $ride) }}" class="vstack gap-2 mt-2 ride-edit-form" data-origin-id="{{ $ride->origin_point_id }}" data-destination-id="{{ $ride->destination_point_id }}" style="min-width: 240px;">
                                    @csrf @method('PATCH')
                                    <label class="small">Departure<input type="datetime-local" name="departure_time" value="{{ $ride->departure_time->format('Y-m-d\TH:i') }}" class="form-control form-control-sm" required></label>
                                    <label class="small">Toll (BDT)<input type="number" name="toll_cost" min="0" max="2000" step="0.01" value="{{ $ride->toll_cost }}" class="form-control form-control-sm" required></label>
                                    <label class="small">Fare method<select name="fare_method" class="form-select form-select-sm" required><option value="equal_split" @selected($ride->fare_method === 'equal_split')>Equal split</option><option value="driver_price" @selected($ride->fare_method === 'driver_price')>Driver price per seat</option></select></label>
                                    <label class="small">Price per seat (BDT)<input type="number" name="price_per_seat" min="0.01" max="100000" step="0.01" value="{{ $ride->price_per_seat }}" class="form-control form-control-sm"></label>
                                    @foreach($ride->stops->skip(1) as $stop)
                                        <label class="small">Pickup stop {{ $loop->iteration }}<select name="stop_point_ids[]" class="form-select form-select-sm"><option value="">Remove stop</option>@foreach($pickupPoints as $point)@if($point->id !== $ride->origin_point_id)<option value="{{ $point->id }}" @selected($stop->pickup_point_id === $point->id)>{{ $point->display_label }}</option>@endif @endforeach</select></label>
                                    @endforeach
                                    <button class="btn btn-outline-primary btn-sm">Save ride</button>
                                </form>
                            </details>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No active rides posted yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.ride-edit-form').forEach((form) => {
    form.addEventListener('submit', (event) => {
        const originId = form.dataset.originId;
        const destinationId = form.dataset.destinationId;
        const seen = new Set();
        const stopInputs = [...form.querySelectorAll('[name="stop_point_ids[]"]')];
        let invalidInput = null;

        stopInputs.forEach((input) => {
            input.setCustomValidity('');
            if (!input.value) return;
            if (input.value === originId || input.value === destinationId) {
                input.setCustomValidity('Origin and campus gate cannot be intermediate pickup stops.');
                invalidInput ??= input;
            } else if (seen.has(input.value)) {
                input.setCustomValidity('Choose each pickup point only once.');
                invalidInput ??= input;
            }
            seen.add(input.value);
        });

        if (invalidInput) {
            event.preventDefault();
            invalidInput.reportValidity();
        }
    });
});
</script>
@endpush
