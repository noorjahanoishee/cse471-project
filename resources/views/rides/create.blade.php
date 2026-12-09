@extends('layouts.app')
@section('title', 'Post a Non-Profit Ride — Bracu Ride Share')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card p-4">
            <h4 class="fw-bold text-primary mb-1">Post a Non-Profit Campus Ride</h4>
            <p class="small text-muted mb-4">
                Fare is calculated automatically from predefined distance + your vehicle's fuel efficiency profile ({{ $user->vehicle->fuel_efficiency_km_per_unit }} km/unit @ ৳{{ $user->vehicle->fuel_price_per_unit }}).
            </p>

            <form method="POST" action="{{ route('rides.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Origin Pickup Point</label>
                        <select name="origin_point_id" id="calc_from_point" class="form-select" required>
                            @foreach($pickupPoints as $p)
                                <option value="{{ $p->id }}" @selected(!$p->is_campus_gate && $loop->first)>{{ $p->display_label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Destination Campus Gate / Point</label>
                        <select name="destination_point_id" id="calc_to_point" class="form-select" required>
                            @foreach($pickupPoints as $p)
                                <option value="{{ $p->id }}" @selected($p->is_campus_gate)>{{ $p->display_label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Departure Date & Time</label>
                        <input type="datetime-local" name="departure_time" class="form-control" value="{{ now()->addDay()->format('Y-m-d\T08:00') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Actual Toll Cost (BDT)</label>
                        <input type="number" step="1" name="toll_cost" id="calc_toll" class="form-control" value="0">
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="same_gender_only" value="1" id="rideSameGender" @checked($user->same_gender_only)>
                            <label class="form-check-label small" for="rideSameGender">Restrict this ride to same-gender riders only</label>
                        </div>
                    </div>
                </div>

                {{-- Hidden inputs for JS live preview --}}
                <input type="hidden" id="calc_efficiency" value="{{ $user->vehicle->fuel_efficiency_km_per_unit }}">
                <input type="hidden" id="calc_fuel_price" value="{{ $user->vehicle->fuel_price_per_unit }}">
                <input type="hidden" id="calc_passengers" value="{{ $user->vehicle->seat_capacity }}">

                <div class="alert alert-light border mt-4 mb-3">
                    <div class="d-flex justify-content-between small">
                        <span>Distance: <strong id="out_distance">--</strong></span>
                        <span>Fuel Charge: <strong id="out_fuel_cost">--</strong></span>
                        <span>Total Non-Profit Cost: <strong id="out_total_cost" class="text-primary">--</strong></span>
                        <span>At Full Capacity ({{ $user->vehicle->seat_capacity }} seats): <strong id="out_per_passenger" class="text-success">--</strong>/rider</span>
                    </div>
                    <div id="calc_route_alert" class="text-danger small mt-2 d-none"></div>
                </div>

                <button class="btn btn-primary w-100 fw-semibold">Publish Non-Profit Ride</button>
            </form>
        </div>
    </div>
</div>

<script id="distance-matrix-data" type="application/json">@json($distanceMatrix)</script>
@endsection

@push('scripts')
<script src="{{ asset('js/fare-calculator.js') }}"></script>
@endpush
