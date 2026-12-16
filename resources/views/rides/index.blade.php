@extends('layouts.app')
@section('title', 'Available Rides — Bracu Ride Share')

@section('content')
<h3 class="fw-bold mb-3">Available Campus Rides</h3>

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
        <div class="col-md-6">
            <div class="card p-3 h-100">
                <div class="d-flex justify-content-between">
                    <h6 class="fw-bold">{{ $ride->originPoint->name }} → {{ $ride->destinationPoint->name }}</h6>
                    <span class="badge badge-nonprofit">{{ $ride->distance_km }} km</span>
                </div>
                <div class="small text-muted mb-2">
                    <i class="bi bi-calendar-event me-1"></i>{{ $ride->departure_time->format('d M Y, h:i A') }}
                    @if($ride->same_gender_only)
                        <span class="badge bg-info text-dark ms-1">Same-Gender Only</span>
                    @endif
                </div>
                <div class="small mb-2">
                    <strong>Driver:</strong>
                    <a href="{{ route('users.ratings', $ride->driver) }}" class="text-decoration-none fw-semibold">{{ $ride->driver->name }}</a>
                    @php $dAvg = $ride->driver->averageRating(); $dCount = $ride->driver->ratingCount(); @endphp
                    <span class="badge bg-light text-dark border ms-1">
                        <i class="bi bi-star-fill text-warning me-1"></i>{{ $dCount > 0 ? number_format($dAvg, 2) . " ({$dCount})" : 'New' }}
                    </span>
                    @if($user->canViewContactOf($ride->driver))
                        <span class="text-success ms-1">({{ $ride->driver->phone }})</span>
                    @else
                        <span class="privacy-masked ms-1"><i class="bi bi-lock-fill"></i> Contact private until booked</span>
                    @endif
                    <br>
                    <strong>Vehicle:</strong> {{ $ride->vehicle_summary }}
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
                        <form method="POST" action="{{ route('rides.book', $ride) }}">
                            @csrf
                            <button class="btn btn-primary btn-sm">Request Seat</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-light border text-center">No open rides match your criteria.</div></div>
    @endforelse
</div>
@endsection
