@extends('layouts.app')
@section('title', 'Register — Bracu Ride Share')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card p-4">
            <h4 class="fw-bold text-primary mb-1">Student Registration</h4>
            <p class="text-muted small mb-4">Only BRAC University students (@g.bracu.ac.bd / @bracu.ac.bd) can register.</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">BRACU Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="student@g.bracu.ac.bd" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Student ID</label>
                        <input type="text" name="student_id" value="{{ old('student_id') }}" class="form-control" placeholder="23201362" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="017XXXXXXXX" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select" required>
                            <option value="male" @selected(old('gender') === 'male')>Male</option>
                            <option value="female" @selected(old('gender') === 'female')>Female</option>
                            <option value="other" @selected(old('gender') === 'other')>Other</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Home Area</label>
                        <input type="text" name="home_area" value="{{ old('home_area') }}" class="form-control" placeholder="e.g., Uttara, Dhanmondi, Mirpur" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Register As</label>
                        <select name="role" id="role_select" class="form-select" required>
                            <option value="rider" @selected(old('role') === 'rider')>Rider (Looking for rides)</option>
                            <option value="driver" @selected(old('role') === 'driver')>Driver (Offer non-profit rides)</option>
                        </select>
                    </div>

                    {{-- Driver-only fields --}}
                    <div id="driver_fields" class="col-12 {{ old('role') === 'driver' ? '' : 'd-none' }}">
                        <div class="p-3 rounded bg-light border">
                            <h6 class="fw-bold text-primary mb-3"><i class="bi bi-car-front me-1"></i>Driver License & Vehicle Details (Admin Approval Required)</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Driving License Number</label>
                                    <input type="text" name="license_number" value="{{ old('license_number') }}" class="form-control driver-req">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Plate Number</label>
                                    <input type="text" name="plate_number" value="{{ old('plate_number') }}" class="form-control driver-req" placeholder="DHAKA METRO-GA XX-XXXX">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Vehicle Type</label>
                                    <select name="vehicle_type" class="form-select driver-req">
                                        @foreach(['Sedan', 'Hatchback', 'SUV', 'Microbus', 'Bike'] as $t)
                                            <option value="{{ $t }}" @selected(old('vehicle_type') === $t)>{{ $t }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Model Name</label>
                                    <input type="text" name="model_name" value="{{ old('model_name') }}" class="form-control" placeholder="e.g., Toyota Axio">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Seats</label>
                                    <input type="number" name="seat_capacity" value="{{ old('seat_capacity', 3) }}" min="1" max="12" class="form-control driver-req">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Color</label>
                                    <input type="text" name="color" value="{{ old('color') }}" class="form-control driver-req" placeholder="White">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Fuel Type</label>
                                    <select name="fuel_type" class="form-select driver-req">
                                        @foreach($defaultFuelPrices as $type => $price)
                                            <option value="{{ $type }}" @selected(old('fuel_type') === $type)>{{ strtoupper($type) }} (৳{{ $price }}/unit)</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Base Fuel Efficiency (km per L/m³)</label>
                                    <input type="number" step="0.5" name="fuel_efficiency_km_per_unit" value="{{ old('fuel_efficiency_km_per_unit', 12) }}" class="form-control driver-req">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Password (min 8 chars)</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>

                <button class="btn btn-primary w-100 mt-4 fw-semibold">Create Account</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('role_select').addEventListener('change', function () {
    const isDriver = this.value === 'driver';
    document.getElementById('driver_fields').classList.toggle('d-none', !isDriver);
    document.querySelectorAll('.driver-req').forEach(el => el.required = isDriver);
});
</script>
@endpush
