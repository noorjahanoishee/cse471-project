@extends('layouts.app')
@section('title', 'Safety Center — Bracu Ride Share')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-0"><i class="bi bi-shield-fill-check text-success me-2"></i>Safety Center</h3>
        <small class="text-muted">Manage your emergency contact, toggle same-gender-only rides, and share driver, plate &amp; route details in one click.</small>
    </div>
    <a href="{{ route('complaints.index') }}" class="btn btn-outline-danger btn-sm">
        <i class="bi bi-flag-fill me-1"></i>Report a Safety Issue
    </a>
</div>

<div class="row g-4">
    {{-- Emergency Contact & Same-Gender Preference --}}
    <div class="col-lg-5">
        <div class="card p-4 mb-4">
            <h5 class="fw-bold text-primary mb-1"><i class="bi bi-person-lines-fill me-2"></i>Emergency Contact &amp; Preferences</h5>
            <p class="small text-muted mb-3">Save a trusted family member or friend to quickly share trip details before or during any ride.</p>

            <form method="POST" action="{{ route('safety.emergency-contact.update') }}">
                @csrf
                @method('PUT')
                <div class="mb-2">
                    <label class="form-label small">Emergency Contact Name</label>
                    <input type="text" name="emergency_contact_name"
                           value="{{ old('emergency_contact_name', $user->emergency_contact_name) }}"
                           class="form-control form-control-sm" placeholder="e.g., Farhana Rahman" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-md-6">
                        <label class="form-label small">Contact Phone</label>
                        <input type="text" name="emergency_contact_phone"
                               value="{{ old('emergency_contact_phone', $user->emergency_contact_phone) }}"
                               class="form-control form-control-sm" placeholder="017XXXXXXXX" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Relationship</label>
                        <select name="emergency_contact_relation" class="form-select form-select-sm" required>
                            @foreach(['Parent', 'Sibling', 'Spouse', 'Guardian', 'Close Friend', 'Roommate'] as $rel)
                                <option value="{{ $rel }}" @selected(old('emergency_contact_relation', $user->emergency_contact_relation) === $rel)>{{ $rel }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small">Contact Email (Optional)</label>
                    <input type="email" name="emergency_contact_email"
                           value="{{ old('emergency_contact_email', $user->emergency_contact_email) }}"
                           class="form-control form-control-sm" placeholder="contact@example.com">
                </div>

                <hr class="my-3">

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="same_gender_only" value="1"
                           id="safetySameGenderSwitch" @checked(old('same_gender_only', $user->same_gender_only))>
                    <label class="form-check-label small" for="safetySameGenderSwitch">
                        <strong>Same-Gender-Only Rides</strong><br>
                        <span class="text-muted">Only show and match with students of your gender ({{ ucfirst($user->gender) }}).</span>
                    </label>
                </div>

                <button class="btn btn-success btn-sm w-100"><i class="bi bi-shield-check me-1"></i>Save Safety Settings</button>
            </form>
        </div>

        <div class="card p-3 bg-light border">
            <h6 class="fw-bold small mb-2"><i class="bi bi-patch-check-fill text-success me-1"></i>Pre-Booking Verification Promise</h6>
            <p class="small text-muted mb-0">
                Before confirming any seat request, riders always see the driver's <strong>Admin-Verified Status</strong> and <strong>Registered Vehicle Plate Number</strong>. Contact information stays private until an active booking exists.
            </p>
        </div>
    </div>

    {{-- Share Active Ride Details & Share History --}}
    <div class="col-lg-7">
        <div class="card p-4 mb-4">
            <h5 class="fw-bold text-primary mb-1"><i class="bi bi-share-fill me-2"></i>Share Active Ride Details</h5>
            <p class="small text-muted mb-3">
                Share the driver's name, verified status, vehicle plate, and campus route with
                @if($user->hasEmergencyContact())
                    <strong>{{ $user->emergency_contact_name }}</strong> ({{ $user->emergency_contact_phone }}).
                @else
                    <span class="text-danger">your emergency contact (save one on the left first)</span>.
                @endif
            </p>

            @forelse($activeBookings as $booking)
                @php $ride = $booking->ride; @endphp
                <div class="border rounded p-3 mb-3 bg-light">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                        <div>
                            <div class="fw-bold">{{ $ride->originPoint->name }} &rarr; {{ $ride->destinationPoint->name }}</div>
                            <div class="small text-muted mb-1">
                                <i class="bi bi-clock me-1"></i>{{ $ride->departure_time->format('d M Y, h:i A') }}
                                • Status: <span class="badge {{ $booking->status === 'confirmed' ? 'bg-success' : 'bg-warning text-dark' }}">{{ ucfirst($booking->status) }}</span>
                            </div>
                            <div class="small">
                                <strong>Driver:</strong> {{ $ride->driver->name }}
                                @if($ride->driver_verified)
                                    <span class="badge bg-success ms-1"><i class="bi bi-patch-check-fill me-1"></i>Verified</span>
                                @else
                                    <span class="badge bg-secondary ms-1">Unverified</span>
                                @endif
                                <br>
                                <strong>Vehicle Plate:</strong> <code>{{ $ride->vehicle_plate }}</code>
                                <span class="text-muted">({{ $ride->vehicle_summary }})</span>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('safety.bookings.share', $booking) }}">
                            @csrf
                            <button class="btn btn-primary btn-sm" @disabled(!$user->hasEmergencyContact())>
                                <i class="bi bi-send-check me-1"></i>Share with Emergency Contact
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="alert alert-light border text-center small text-muted mb-0">
                    You have no active bookings right now. Once you book or host a ride, you can share its live safety details here.
                </div>
            @endforelse
        </div>

        {{-- Share History --}}
        <div class="card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-clock-history text-primary me-1"></i>Recent Shared Ride Safety Logs</h6>
            @forelse($safetyShares as $share)
                @php
                    $isLatest = session('latest_share_id') == $share->id;
                    $smsHref = 'sms:' . preg_replace('/[^0-9+]/', '', $share->contact_phone) . '?body=' . rawurlencode($share->shared_message);
                @endphp
                <div class="border rounded p-3 mb-2 {{ $isLatest ? 'border-success bg-light' : '' }}">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-1">
                        <div>
                            <strong class="small">{{ $share->route_summary }}</strong>
                            <div class="small text-muted">
                                Shared with <strong>{{ $share->contact_name }}</strong> ({{ $share->contact_phone }}) • {{ $share->shared_at->format('d M Y, h:i A') }}
                            </div>
                        </div>
                        <span class="badge bg-dark">Plate: {{ $share->vehicle_plate }}</span>
                    </div>
                    <div class="small mb-2">
                        Driver: <strong>{{ $share->driver_name }}</strong>
                        @if($share->driver_verified)
                            <span class="badge bg-success ms-1"><i class="bi bi-patch-check-fill me-1"></i>Verified</span>
                        @endif
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('safety.shared.show', $share->share_token) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-box-arrow-up-right me-1"></i>Open Trip Card
                        </a>
                        <button type="button" class="btn btn-outline-secondary btn-sm copy-share-btn" data-message="{{ $share->shared_message }}">
                            <i class="bi bi-clipboard me-1"></i>Copy Details
                        </button>
                        <a href="{{ $smsHref }}" class="btn btn-outline-success btn-sm">
                            <i class="bi bi-chat-dots me-1"></i>Send SMS
                        </a>
                    </div>
                </div>
            @empty
                <p class="small text-muted mb-0">No ride details have been shared yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.copy-share-btn').forEach(btn => {
    btn.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(btn.dataset.message || '');
            const original = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check-lg me-1"></i>Copied!';
            setTimeout(() => { btn.innerHTML = original; }, 2000);
        } catch (e) {
            alert(btn.dataset.message || '');
        }
    });
});
</script>
@endpush
