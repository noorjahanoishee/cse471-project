@extends('layouts.app')
@section('title', 'Driver Dashboard — Bracu Ride Share')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Driver Dashboard</h3>
        <span class="text-muted small">{{ $user->name }} • Student ID: {{ $user->student_id }}</span>
    </div>
    <div>
        @if($user->isApprovedDriver())
            <a href="{{ route('rides.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Post Non-Profit Ride</a>
        @endif
        <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary">Profile & payment settings</a>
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
    <div class="col-md-4">
        <div class="card p-3">
            <div class="small text-muted">Verification Status</div>
            <div class="fs-5 fw-bold text-capitalize {{ $user->isApprovedDriver() ? 'text-success' : 'text-warning' }}">
                {{ $user->driver_status }}
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3">
            <div class="small text-muted">Active Vehicle & Fuel Efficiency</div>
            @if($user->vehicle)
                <div class="fw-semibold">{{ $user->vehicle->summary }}</div>
                <div class="small text-muted">{{ $user->vehicle->seat_capacity }} seats • {{ $user->vehicle->fuel_efficiency_km_per_unit }} km/unit ({{ strtoupper($user->vehicle->fuel_type) }})</div>
            @else
                <div class="text-danger small">No vehicle configured</div>
            @endif
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3">
            <div class="small text-muted">Pending Ride Requests</div>
            <div class="fs-4 fw-bold text-primary">{{ $pendingRequestsCount }}</div>
            <a href="{{ route('bookings.index') }}" class="small">Review in My Bookings →</a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Your Active Posted Rides</div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Route</th>
                    <th>Departure</th>
                    <th>Vehicle Snapshot</th>
                    <th>Distance & Non-Profit Cost</th>
                    <th>Seats Left</th>
                    <th>Manage</th>
                </tr>
            </thead>
            <tbody>
                @forelse($upcomingRides as $ride)
                    <tr>
                        <td><strong>{{ $ride->originPoint->name }}</strong> → {{ $ride->destinationPoint->name }}</td>
                        <td>{{ $ride->departure_time->format('d M Y, h:i A') }}</td>
                        <td class="small">{{ $ride->vehicle_summary }}</td>
                        <td>
                            <div>{{ $ride->distance_km }} km • Total: <strong>৳{{ number_format($ride->total_non_profit_cost, 2) }}</strong></div>
                            <div class="small text-muted">Fuel: ৳{{ number_format($ride->estimated_fuel_cost, 2) }} + Toll: ৳{{ number_format($ride->toll_cost, 2) }}</div>
                            <div class="small">{{ $ride->fare_method === 'driver_price' ? 'Driver price: ৳' . number_format($ride->price_per_seat, 2) . '/seat' : 'Equal split' }}</div>
                        </td>
                        <td><span class="badge bg-primary">{{ $ride->available_seats }} / {{ $ride->total_seats }}</span></td>
                        <td>
                            <details>
                                <summary class="small">Edit ride</summary>
                                <form method="POST" action="{{ route('rides.update', $ride) }}" class="vstack gap-2 mt-2 ride-edit-form" data-origin-id="{{ $ride->origin_point_id }}" data-destination-id="{{ $ride->destination_point_id }}">
                                    @csrf @method('PATCH')
                                    <label class="small">Departure<input type="datetime-local" name="departure_time" value="{{ $ride->departure_time->format('Y-m-d\\TH:i') }}" class="form-control form-control-sm" required></label>
                                    <label class="small">Toll (BDT)<input type="number" name="toll_cost" min="0" max="2000" step="0.01" value="{{ $ride->toll_cost }}" class="form-control form-control-sm" required></label>
                                    <label class="small">Fare method<select name="fare_method" class="form-select form-select-sm" required><option value="equal_split" @selected($ride->fare_method === 'equal_split')>Equal split</option><option value="driver_price" @selected($ride->fare_method === 'driver_price')>Driver price per seat</option></select></label>
                                    <label class="small">Price per seat (BDT)<input type="number" name="price_per_seat" min="0.01" max="100000" step="0.01" value="{{ $ride->price_per_seat }}" class="form-control form-control-sm"></label>
                                    @foreach($ride->stops->skip(1) as $stop)
                                        <label class="small">Pickup stop {{ $loop->iteration }}<select name="stop_point_ids[]" class="form-select form-select-sm"><option value="">Remove stop</option>@foreach($pickupPoints as $point)@if($point->id !== $ride->origin_point_id)<option value="{{ $point->id }}" @selected($stop->pickup_point_id === $point->id)>{{ $point->display_label }}</option>@endif @endforeach</select></label>
                                    @endforeach
                                    <button class="btn btn-outline-primary btn-sm">Save ride</button>
                                </form>
                            </details>
                            <form method="POST" action="{{ route('rides.cancel', $ride) }}" class="mt-2" onsubmit="return confirm('Cancel this ride and notify confirmed riders?')">
                                @csrf
                                <button class="btn btn-outline-danger btn-sm">Cancel ride</button>
                            </form>
                            @if($ride->departure_time->lte(now()))
                                <form method="POST" action="{{ route('rides.complete', $ride) }}" class="mt-1" onsubmit="return confirm('Mark this ride complete?')">
                                    @csrf
                                    <button class="btn btn-success btn-sm">Complete ride</button>
                                </form>
                            @endif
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
