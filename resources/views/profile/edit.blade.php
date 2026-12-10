@extends('layouts.app')
@section('title', 'Profile & Vehicle Management — Bracu Ride Share')

@section('content')
<h3 class="fw-bold mb-4">User Profile & Vehicle Management</h3>

<div class="row g-4">
    {{-- Personal Details & Ride Preferences (All Users) --}}
    <div class="col-lg-6">
        <div class="card p-4">
            <h5 class="fw-bold text-primary mb-3"><i class="bi bi-person-gear me-2"></i>Personal Details & Preferences</h5>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">University Email (Locked)</label>
                        <input type="text" value="{{ $user->email }}" class="form-control" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Student ID (Locked)</label>
                        <input type="text" value="{{ $user->student_id }}" class="form-control" disabled>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select" required>
                            @foreach(['male' => 'Male', 'female' => 'Female', 'other' => 'Other'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('gender', $user->gender) === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Home Area</label>
                    <input type="text" name="home_area" value="{{ old('home_area', $user->home_area) }}" class="form-control" required>
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="same_gender_only" value="1" id="sameGenderSwitch" @checked(old('same_gender_only', $user->same_gender_only))>
                    <label class="form-check-label" for="sameGenderSwitch">
                        <strong>Same-Gender-Only Rides</strong> (Only match with students of the same gender)
                    </label>
                </div>
                <div class="alert alert-light border small text-muted">
                    <i class="bi bi-shield-lock me-1"></i>
                    <strong>Privacy Guarantee:</strong> Your phone number and email are visible only to users involved in an active (Pending or Confirmed) booking with you.
                </div>
                <button class="btn btn-primary">Save Personal Profile</button>
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card p-4">
            <h5 class="fw-bold text-primary mb-3"><i class="bi bi-wallet2 me-2"></i>Preferred reimbursement method</h5>
            <form method="POST" action="{{ route('profile.payment-method.update') }}" id="payment-method-form">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label" for="payment-method">Method</label>
                    <select class="form-select" name="method" id="payment-method" required>
                        <option value="cash_on_hand" @selected(old('method', $user->paymentMethod->method ?? 'cash_on_hand') === 'cash_on_hand')>Cash on Hand</option>
                        <option value="bkash" @selected(old('method', $user->paymentMethod->method ?? '') === 'bkash')>bKash</option>
                        <option value="nagad" @selected(old('method', $user->paymentMethod->method ?? '') === 'nagad')>Nagad</option>
                    </select>
                </div>
                <div class="mb-3" id="wallet-identifier-field">
                    <label class="form-label" for="wallet-identifier">Wallet mobile number</label>
                    <input class="form-control" type="tel" name="wallet_identifier" id="wallet-identifier" inputmode="tel" autocomplete="tel" pattern="(\+?88)?01[3-9][0-9]{8}" maxlength="20" value="{{ old('wallet_identifier', $user->paymentMethod->wallet_identifier ?? '') }}" placeholder="01XXXXXXXXX">
                </div>
                <p class="small text-muted">Only your confirmed or completed ride participants can see the reimbursement contact. Never enter a wallet PIN, password, or OTP.</p>
                <button class="btn btn-primary">Save payment preference</button>
            </form>
        </div>
    </div>

    {{-- Vehicle & Base Fuel Efficiency Profile (Drivers Only) --}}
    <div class="col-lg-6">
        @if($user->isDriver())
            <div class="card p-4">
                <h5 class="fw-bold text-primary mb-1"><i class="bi bi-car-front me-2"></i>Vehicle & Fuel Efficiency Profile</h5>
                <p class="small text-muted mb-3">Updates apply <strong>immediately</strong> to all your future rides and recalculate non-profit fuel costs automatically.</p>

                <form method="POST" action="{{ route('profile.vehicle.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Vehicle Type</label>
                            <select name="type" class="form-select" required>
                                @foreach(['Sedan', 'Hatchback', 'SUV', 'Microbus', 'Bike'] as $t)
                                    <option value="{{ $t }}" @selected(old('type', $user->vehicle->type ?? '') === $t)>{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Model Name</label>
                            <input type="text" name="model_name" value="{{ old('model_name', $user->vehicle->model_name ?? '') }}" class="form-control" placeholder="e.g., Toyota Corolla Axio">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Plate Number</label>
                            <input type="text" name="plate_number" value="{{ old('plate_number', $user->vehicle->plate_number ?? '') }}" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Seat Capacity</label>
                            <input type="number" name="seat_capacity" min="1" max="12" value="{{ old('seat_capacity', $user->vehicle->seat_capacity ?? 3) }}" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Color</label>
                            <input type="text" name="color" value="{{ old('color', $user->vehicle->color ?? '') }}" class="form-control" required>
                        </div>

                        <div class="col-12"><hr class="my-1"><strong class="small text-success">Non-Profit Fuel Efficiency Profile (Module 2 Feature 2)</strong></div>

                        <div class="col-md-4">
                            <label class="form-label">Fuel Type</label>
                            <select name="fuel_type" id="veh_fuel_type" class="form-select" required>
                                @foreach($defaultFuelPrices as $type => $price)
                                    <option value="{{ $type }}" data-price="{{ $price }}" @selected(old('fuel_type', $user->vehicle->fuel_type ?? 'octane') === $type)>{{ strtoupper($type) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Efficiency (km/unit)</label>
                            <input type="number" step="0.1" name="fuel_efficiency_km_per_unit" value="{{ old('fuel_efficiency_km_per_unit', $user->vehicle->fuel_efficiency_km_per_unit ?? 12) }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Fuel Price (৳/unit)</label>
                            <input type="number" step="0.5" id="veh_fuel_price" name="fuel_price_per_unit" value="{{ old('fuel_price_per_unit', $user->vehicle->fuel_price_per_unit ?? 135) }}" class="form-control" required>
                        </div>
                    </div>

                    <button class="btn btn-success mt-4">Save Vehicle & Sync Future Rides</button>
                </form>
            </div>
        @else
            <div class="card p-4">
                <h5 class="fw-bold mb-2">Vehicle Management</h5>
                <p class="text-muted small mb-0">
                    Vehicle registration and fuel efficiency profiles are available for <strong>Driver</strong> accounts.
                    As a Rider, you can view every driver's verified vehicle plate, color, and non-profit fuel breakdown before booking.
                </p>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
const paymentMethod = document.getElementById('payment-method');
const walletIdentifierField = document.getElementById('wallet-identifier-field');
const walletIdentifier = document.getElementById('wallet-identifier');
function updateWalletField() {
    const walletSelected = paymentMethod.value === 'bkash' || paymentMethod.value === 'nagad';
    walletIdentifierField.classList.toggle('d-none', !walletSelected);
    walletIdentifier.required = walletSelected;
}
paymentMethod.addEventListener('change', updateWalletField);
updateWalletField();

const ft = document.getElementById('veh_fuel_type');
const fp = document.getElementById('veh_fuel_price');
if (ft && fp) {
    ft.addEventListener('change', () => {
        const opt = ft.options[ft.selectedIndex];
        if (opt.dataset.price) fp.value = opt.dataset.price;
    });
}
</script>
@endpush
