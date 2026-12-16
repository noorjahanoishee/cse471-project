@extends('layouts.app')
@section('title', 'Shared Trip Safety Card — Bracu Ride Share')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card p-4 border-success border-2">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <span class="badge bg-success mb-1"><i class="bi bi-shield-fill-check me-1"></i>BRACU Ride Share Safety Card</span>
                    <h4 class="fw-bold mb-0">{{ $share->route_summary }}</h4>
                </div>
                <span class="badge bg-dark fs-6">{{ $share->vehicle_plate }}</span>
            </div>

            <div class="alert alert-light border small mb-3">
                Shared by <strong>{{ $share->user->name }}</strong> (Student ID: <code>{{ $share->user->student_id }}</code>)
                with emergency contact <strong>{{ $share->contact_name }}</strong> ({{ $share->contact_relation ?? 'Emergency Contact' }})
                on {{ $share->shared_at->format('d M Y, h:i A') }}.
            </div>

            <div class="row g-3 small mb-3">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded h-100">
                        <div class="text-muted mb-1">Driver Details</div>
                        <div class="fw-bold fs-6">{{ $share->driver_name }}</div>
                        @if($share->driver_verified)
                            <span class="badge bg-success mt-1"><i class="bi bi-patch-check-fill me-1"></i>Admin-Verified BRACU Driver</span>
                        @else
                            <span class="badge bg-warning text-dark mt-1">Verification Pending</span>
                        @endif
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded h-100">
                        <div class="text-muted mb-1">Vehicle &amp; License Plate</div>
                        <div class="fw-bold fs-6"><code>{{ $share->vehicle_plate }}</code></div>
                        <div class="text-muted mt-1">{{ $share->vehicle_summary }}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded h-100">
                        <div class="text-muted mb-1">Planned Route</div>
                        <div class="fw-semibold">{{ $share->route_summary }}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded h-100">
                        <div class="text-muted mb-1">Scheduled Departure</div>
                        <div class="fw-semibold">{{ $share->departure_time->format('d M Y, h:i A') }}</div>
                    </div>
                </div>
            </div>

            <div class="p-3 bg-light rounded small">
                <div class="text-muted mb-1">Shareable Summary Text</div>
                <div class="font-monospace">{{ $share->shared_message }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
