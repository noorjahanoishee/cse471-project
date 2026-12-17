@extends('layouts.app')
@section('title', 'Post a Ride — Bracu Ride Share')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card p-4">
            <h4 class="fw-bold text-primary mb-1">Publish a campus ride</h4>
            <p class="small text-muted mb-4">Choose approved stops and a transparent fare method. No GPS is used.</p>

            <form method="POST" action="{{ route('rides.store') }}" id="ride-form">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="calc_from_point">Origin</label>
                        <select name="origin_point_id" id="calc_from_point" class="form-select" required>
                            @foreach($pickupPoints->where('is_campus_gate', false) as $point)
                                <option value="{{ $point->id }}" @selected(old('origin_point_id', $loop->first ? $point->id : null) == $point->id)>{{ $point->display_label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="calc_to_point">Campus gate</label>
                        <select name="destination_point_id" id="calc_to_point" class="form-select" required>
                            @foreach($pickupPoints->where('is_campus_gate', true) as $point)
                                <option value="{{ $point->id }}" @selected(old('destination_point_id', $loop->first ? $point->id : null) == $point->id)>{{ $point->display_label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label d-block">Pickup stops, in route order</label>
                        <div id="stop-list" class="vstack gap-2">
                            @for($index = 0; $index < 3; $index++)
                                <div class="row g-2 align-items-center stop-row">
                                    <div class="col-auto small text-muted stop-number">{{ $index + 1 }}</div>
                                    <div class="col">
                                        <select name="stop_point_ids[]" class="form-select form-select-sm">
                                            <option value="">No additional stop</option>
                                            @foreach($pickupPoints->where('is_campus_gate', false) as $point)
                                                <option value="{{ $point->id }}">{{ $point->display_label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endfor
                        </div>
                        <button type="button" class="btn btn-outline-secondary btn-sm mt-2" id="add-stop">Add stop</button>
                    </div>

                    <div class="col-12">
                        <label class="form-label d-block">Schedule</label>
                        <div class="btn-group" role="group" aria-label="Ride schedule type">
                            <input class="btn-check" type="radio" name="schedule_mode" value="one_time" id="schedule-once" checked>
                            <label class="btn btn-outline-primary" for="schedule-once">One time</label>
                            <input class="btn-check" type="radio" name="schedule_mode" value="recurring" id="schedule-recurring">
                            <label class="btn btn-outline-primary" for="schedule-recurring">Recurring</label>
                        </div>
                    </div>
                    <div class="col-md-6" id="once-fields">
                        <label class="form-label" for="departure-time">Departure date and time</label>
                        <input type="datetime-local" name="departure_time" id="departure-time" class="form-control" value="{{ old('departure_time', now()->addDay()->format('Y-m-d\\TH:i')) }}">
                    </div>
                    <div class="col-md-6 d-none recurring-field">
                        <label class="form-label" for="schedule-start">First date</label>
                        <input type="date" name="schedule_start_date" id="schedule-start" class="form-control" min="{{ now()->toDateString() }}">
                    </div>
                    <div class="col-md-6 d-none recurring-field">
                        <label class="form-label" for="schedule-end">Last date, maximum 90 days</label>
                        <input type="date" name="schedule_end_date" id="schedule-end" class="form-control" min="{{ now()->toDateString() }}">
                    </div>
                    <div class="col-md-6 d-none recurring-field">
                        <label class="form-label" for="recurring-time">Departure time</label>
                        <input type="time" name="recurring_departure_time" id="recurring-time" class="form-control">
                    </div>
                    <div class="col-12 d-none recurring-field" id="weekday-fields">
                        <label class="form-label d-block">Repeat on</label>
                        @foreach([0 => 'Sunday', 1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday'] as $day => $label)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="weekdays[]" value="{{ $day }}" id="weekday-{{ $day }}" checked>
                                <label class="form-check-label" for="weekday-{{ $day }}">{{ $label }}</label>
                            </div>
                        @endforeach
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="fare-method">Fare calculation</label>
                        <select name="fare_method" id="fare-method" class="form-select" required>
                            <option value="equal_split">Equal split of fuel and toll cost</option>
                            <option value="driver_price">Driver-defined price per seat</option>
                        </select>
                    </div>
                    <div class="col-md-6 d-none" id="seat-price-field">
                        <label class="form-label" for="seat-price">Price per seat (BDT)</label>
                        <input type="number" min="0.01" max="100000" step="0.01" name="price_per_seat" id="seat-price" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="calc_toll">Estimated toll cost (BDT)</label>
                        <input type="number" min="0" max="2000" step="0.01" name="toll_cost" id="calc_toll" class="form-control" value="0">
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="same_gender_only" value="1" id="rideSameGender" @checked($user->same_gender_only)>
                            <label class="form-check-label" for="rideSameGender">Restrict this ride to same-gender riders</label>
                        </div>
                    </div>
                </div>

                <input type="hidden" id="calc_efficiency" value="{{ $user->vehicle->fuel_efficiency_km_per_unit }}">
                <input type="hidden" id="calc_fuel_price" value="{{ $user->vehicle->fuel_price_per_unit }}">
                <input type="hidden" id="calc_passengers" value="{{ $user->vehicle->seat_capacity }}">
                <div class="alert alert-light border mt-4 mb-3">
                    <div class="d-flex flex-wrap justify-content-between gap-2 small">
                        <span>Distance: <strong id="out_distance">--</strong></span>
                        <span>Fuel: <strong id="out_fuel_cost">--</strong></span>
                        <span>Estimated trip cost: <strong id="out_total_cost" class="text-primary">--</strong></span>
                        <span>Equal split estimate: <strong id="out_per_passenger" class="text-success">--</strong>/rider</span>
                    </div>
                    <div id="calc_route_alert" class="text-danger small mt-2 d-none"></div>
                </div>
                <button class="btn btn-primary w-100 fw-semibold">Publish ride</button>
            </form>
        </div>
    </div>
</div>

<script id="distance-matrix-data" type="application/json">@json($distanceMatrix)</script>
@endsection

@push('scripts')
<script src="{{ asset('js/fare-calculator.js') }}"></script>
<script>
const scheduleRadios = document.querySelectorAll('[name="schedule_mode"]');
const onceFields = document.getElementById('once-fields');
const recurringFields = document.querySelectorAll('.recurring-field');
const departureInput = document.getElementById('departure-time');
const recurringInputs = document.querySelectorAll('#schedule-start, #schedule-end, #recurring-time');
const fareMethod = document.getElementById('fare-method');
const seatPriceField = document.getElementById('seat-price-field');
const seatPriceInput = document.getElementById('seat-price');

function updateScheduleFields() {
    const recurring = document.getElementById('schedule-recurring').checked;
    onceFields.classList.toggle('d-none', recurring);
    recurringFields.forEach((field) => field.classList.toggle('d-none', !recurring));
    departureInput.required = !recurring;
    recurringInputs.forEach((input) => { input.required = recurring; });
}

function updateFareFields() {
    const driverPrice = fareMethod.value === 'driver_price';
    seatPriceField.classList.toggle('d-none', !driverPrice);
    seatPriceInput.required = driverPrice;
}

scheduleRadios.forEach((radio) => radio.addEventListener('change', updateScheduleFields));
fareMethod.addEventListener('change', updateFareFields);
updateScheduleFields();
updateFareFields();

document.getElementById('add-stop').addEventListener('click', () => {
    const list = document.getElementById('stop-list');
    if (list.children.length >= 10) return;
    const row = list.firstElementChild.cloneNode(true);
    row.querySelector('select').value = '';
    row.querySelector('.stop-number').textContent = list.children.length + 1;
    list.appendChild(row);
});

document.getElementById('ride-form').addEventListener('submit', (event) => {
    const originId = document.getElementById('calc_from_point').value;
    const destinationId = document.getElementById('calc_to_point').value;
    const seen = new Set();
    const stopInputs = [...document.querySelectorAll('#ride-form [name="stop_point_ids[]"]')];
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
</script>
@endpush
