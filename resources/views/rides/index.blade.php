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
                @if($ride->stops->isNotEmpty())
                    <div class="small mb-2"><strong>Ordered pickup stops:</strong>
                        <ol class="mb-0 ps-3">
                            @foreach($ride->stops as $stop)
                                <li>{{ $stop->pickupPoint->display_label }}</li>
                            @endforeach
                        </ol>
                    </div>
                @endif
                <div class="small mb-2">
                    <strong>Driver:</strong> {{ $ride->driver->name }}
                    @if($ride->driver->isTrustedVerified())
                        <span class="badge bg-success ms-1"><i class="bi bi-patch-check-fill me-1"></i>Verified ({{ number_format($ride->driver->trust_score, 0) }})</span>
                    @else
                        <span class="badge bg-light text-dark border ms-1">Trust {{ number_format($ride->driver->trust_score, 0) }}</span>
                    @endif
                    @if($user->canViewContactOf($ride->driver))
                        <span class="text-success ms-1">({{ $ride->driver->phone }})</span>
                    @else
                        <span class="privacy-masked ms-1"><i class="bi bi-lock-fill"></i> Contact private until booked</span>
                    @endif
                    <br>
                    <strong>Vehicle:</strong> {{ $ride->vehicle_summary }}
                </div>
                <div class="p-2 bg-light rounded small mb-3">
                    @if($ride->fare_method === 'driver_price')
                        Driver-defined price per seat: <strong class="text-success">৳{{ number_format($ride->price_per_seat, 2) }}</strong>
                    @else
                        Equal split: Fuel <strong>৳{{ number_format($ride->estimated_fuel_cost, 2) }}</strong> + toll <strong>৳{{ number_format($ride->toll_cost, 2) }}</strong> = <strong>৳{{ number_format($ride->total_non_profit_cost, 2) }}</strong><br>
                        Estimated share if you join: <strong class="text-success">৳{{ number_format($ride->currentPerSeatCost(1), 2) }}</strong>
                    @endif
                </div>
                <div class="d-flex justify-content-between align-items-center mt-auto">
                    <span class="badge bg-primary">{{ $ride->available_seats }} / {{ $ride->total_seats }} seats open</span>
                    @if($user->isRider())
                        <form method="POST" action="{{ route('rides.book', $ride) }}">
                            @csrf
                            <label class="form-label small mb-1" for="pickup-{{ $ride->id }}">Pickup point</label>
                            <select class="form-select form-select-sm mb-2" name="pickup_point_id" id="pickup-{{ $ride->id }}" required>
                                @forelse($ride->stops as $stop)
                                    <option value="{{ $stop->pickup_point_id }}">{{ $stop->pickupPoint->display_label }}</option>
                                @empty
                                    <option value="{{ $ride->origin_point_id }}">{{ $ride->originPoint->display_label }}</option>
                                @endforelse
                            </select>
                            @if($user->isLoyalClient() || $user->loyalty_cashback_balance > 0)
                                <select class="form-select form-select-sm mb-2" name="loyalty_benefit" aria-label="Loyalty benefit">
                                    <option value="auto">Loyalty: Auto ({{ ucfirst($user->loyalty_preference) }})</option>
                                    @if($user->isLoyalClient())
                                        <option value="discount">Apply {{ config('trust.loyalty.discount_rate') * 100 }}% Loyal Discount</option>
                                        <option value="cashback">Earn {{ config('trust.loyalty.cashback_rate') * 100 }}% Cashback</option>
                                    @endif
                                    @if($user->loyalty_cashback_balance > 0)
                                        <option value="cashback_redeem">Redeem Cashback (৳{{ number_format($user->loyalty_cashback_balance, 2) }})</option>
                                    @endif
                                </select>
                            @endif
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
