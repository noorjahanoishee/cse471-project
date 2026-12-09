@extends('layouts.app')
@section('title', 'Non-Profit Fare Estimator & Cost-Split Calculator')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Non-Profit Distance-Based Fare Estimator & Cost-Split Calculator</h3>
        <p class="text-muted small mb-0">Computes exact fuel & toll expenses from predefined pickup points (no GPS) and divides them evenly across passengers with 0% driver profit.</p>
    </div>
    <span class="badge badge-nonprofit fs-6 px-3 py-2"><i class="bi bi-patch-check-fill me-1"></i>0% Profit Verified</span>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card p-4">
            <h5 class="fw-bold text-primary mb-3">Route & Vehicle Parameters</h5>

            <div class="mb-3">
                <label class="form-label">Pickup Point</label>
                <select id="calc_from_point" class="form-select">
                    @foreach($pickupPoints as $p)
                        <option value="{{ $p->id }}" @selected(!$p->is_campus_gate && $loop->first)>{{ $p->display_label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Drop-off Point (Campus Gate / Area)</label>
                <select id="calc_to_point" class="form-select">
                    @foreach($pickupPoints as $p)
                        <option value="{{ $p->id }}" @selected($p->is_campus_gate && $p->name === 'BRACU Merul Badda Main Gate')>{{ $p->display_label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Fuel Type</label>
                    <select id="calc_fuel_type" class="form-select">
                        @foreach($defaultFuelPrices as $type => $price)
                            <option value="{{ $type }}" @selected(optional($user->vehicle)->fuel_type === $type)>{{ strtoupper($type) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Fuel Price (৳ / L or m³)</label>
                    <input type="number" step="0.5" id="calc_fuel_price" class="form-control" value="{{ optional($user->vehicle)->fuel_price_per_unit ?? 135 }}">
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Vehicle Efficiency (km / unit)</label>
                    <input type="number" step="0.5" id="calc_efficiency" class="form-control" value="{{ optional($user->vehicle)->fuel_efficiency_km_per_unit ?? 12.5 }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Toll Expense (৳)</label>
                    <input type="number" step="1" id="calc_toll" class="form-control" value="0">
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Number of Passengers</label>
                    <input type="number" min="1" max="12" id="calc_passengers" class="form-control" value="2">
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="calc_include_driver">
                        <label class="form-check-label small" for="calc_include_driver">Include driver in equal split</label>
                    </div>
                </div>
            </div>

            <div id="calc_route_alert" class="alert alert-warning small d-none mb-0"></div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card p-4 mb-4">
            <h5 class="fw-bold text-primary mb-3">Transparent Cost Breakdown</h5>
            <div class="row g-3 text-center mb-3">
                <div class="col-md-4"><div class="p-3 bg-light rounded"><div class="small text-muted">Distance Covered</div><div id="out_distance" class="fs-4 fw-bold text-dark">--</div></div></div>
                <div class="col-md-4"><div class="p-3 bg-light rounded"><div class="small text-muted">Fuel Required</div><div id="out_fuel_units" class="fs-4 fw-bold text-dark">--</div></div></div>
                <div class="col-md-4"><div class="p-3 bg-success bg-opacity-10 rounded border border-success"><div class="small text-success fw-semibold">Your Per-Person Share</div><div id="out_per_passenger" class="fs-4 fw-bold text-success">--</div></div></div>
            </div>

            <ul class="list-group list-group-flush small">
                <li class="list-group-item d-flex justify-content-between"><span>Calculated Fuel Charge (Distance ÷ Efficiency × Rate)</span><strong id="out_fuel_cost">--</strong></li>
                <li class="list-group-item d-flex justify-content-between"><span>Actual Toll Expense (Elevated Expressway / Flyover)</span><strong id="out_toll_cost">--</strong></li>
                <li class="list-group-item d-flex justify-content-between"><span>Driver Profit Margin (Strictly Non-Commercial)</span><strong class="text-success">৳0.00</strong></li>
                <li class="list-group-item d-flex justify-content-between bg-light fw-bold"><span>Total Non-Profit Ride Cost</span><span id="out_total_cost">--</span></li>
            </ul>
        </div>

        <div class="card p-4">
            <h6 class="fw-bold mb-3">Dynamic Cost-Split Comparison (More Passengers = Lower Share)</h6>
            <table class="table table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Split Scenario</th><th>Total Cost</th><th>Cost Per Person</th><th>Compliance</th></tr>
                </thead>
                <tbody id="split_breakdown_body"></tbody>
            </table>
        </div>
    </div>
</div>

<script id="distance-matrix-data" type="application/json">@json($distanceMatrix)</script>
<script id="fuel-prices-data" type="application/json">@json($defaultFuelPrices)</script>
@endsection

@push('scripts')
<script src="{{ asset('js/fare-calculator.js') }}"></script>
@endpush
