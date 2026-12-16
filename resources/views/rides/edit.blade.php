@extends('layouts.app')
@section('title', 'Edit Ride — Bracu Ride Share')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h4 class="fw-bold text-primary mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Posted Ride</h4>
                <a href="{{ route('driver.dashboard') }}" class="btn btn-outline-secondary btn-sm">Back to Dashboard</a>
            </div>
            <div class="alert alert-warning small mb-4">
                <i class="bi bi-bell-fill me-1"></i>
                <strong>Instant Rider Notification:</strong> Saving changes to this ride will immediately notify all confirmed and pending riders so nobody is left waiting.
            </div>

            <form method="POST" action="{{ route('rides.update', $ride) }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Origin Pickup Point</label>
                        <select name="origin_point_id" id="calc_from_point" class="form-select" required>
                            @foreach($pickupPoints as $p)
                                <option value="{{ $p->id }}" @selected(old('origin_point_id', $ride->origin_point_id) == $p->id)>{{ $p->display_label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Destination Campus Gate / Point</label>
                        <select name="destination_point_id" id="calc_to_point" class="form-select" required>
                            @foreach($pickupPoints as $p)
                                <option value="{{ $p->id }}" @selected(old('destination_point_id', $ride->destination_point_id) == $p->id)>{{ $p->display_label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Departure Date &amp; Time</label>
                        <input type="datetime-local" name="departure_time" class="form-control"
                               value="{{ old('departure_time', $ride->departure_time->format('Y-m-d\TH:i')) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Actual Toll Cost (BDT)</label>
                        <input type="number" step="1" name="toll_cost" id="calc_toll" class="form-control"
                               value="{{ old('toll_cost', (int) $ride->toll_cost) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Change Note for Riders (Optional)</label>
                        <input type="text" name="change_note" class="form-control" value="{{ old('change_note') }}"
                               placeholder="e.g., Delayed departure by 15 minutes due to traffic">
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="same_gender_only" value="1" id="rideSameGender"
                                   @checked(old('same_gender_only', $ride->same_gender_only))>
                            <label class="form-check-label small" for="rideSameGender">Restrict this ride to same-gender riders only</label>
                        </div>
                    </div>
                </div>

                <input type="hidden" id="calc_efficiency" value="{{ $user->vehicle->fuel_efficiency_km_per_unit }}">
                <input type="hidden" id="calc_fuel_price" value="{{ $user->vehicle->fuel_price_per_unit }}">
                <input type="hidden" id="calc_passengers" value="{{ $ride->total_seats }}">

                <div class="alert alert-light border mt-4 mb-3">
                    <div class="d-flex justify-content-between small flex-wrap gap-2">
                        <span>Distance: <strong id="out_distance">{{ $ride->distance_km }} km</strong></span>
                        <span>Fuel Charge: <strong id="out_fuel_cost">৳{{ number_format($ride->estimated_fuel_cost, 2) }}</strong></span>
                        <span>Total Non-Profit Cost: <strong id="out_total_cost" class="text-primary">৳{{ number_format($ride->total_non_profit_cost, 2) }}</strong></span>
                        <span>At Full Capacity: <strong id="out_per_passenger" class="text-success">--</strong>/rider</span>
                    </div>
                    <div id="calc_route_alert" class="text-danger small mt-2 d-none"></div>
                </div>

                <button class="btn btn-primary w-100 fw-semibold"><i class="bi bi-save me-1"></i>Save Ride Changes &amp; Notify Riders</button>
            </form>
        </div>
    </div>
</div>

<script id="distance-matrix-data" type="application/json">@json($distanceMatrix)</script>
@endsection

@push('scripts')
<script src="{{ asset('js/fare-calculator.js') }}"></script>
@endpush
