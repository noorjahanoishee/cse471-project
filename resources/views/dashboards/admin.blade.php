@extends('layouts.app')
@section('title', 'Admin Dashboard — Bracu Ride Share')

@section('content')
<<<<<<< HEAD
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Administrator Dashboard</h3>
    <a href="{{ route('admin.analytics.index') }}" class="btn btn-dark">
        <i class="bi bi-bar-chart-line me-1"></i>Analytics & Reports
    </a>
=======
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h3 class="fw-bold mb-0">Administrator Dashboard</h3>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.complaints.index') }}" class="btn btn-danger">
            <i class="bi bi-flag-fill me-1"></i>Complaints &amp; Action Logs
            @if(($stats['pending_complaints'] ?? 0) > 0)
                <span class="badge bg-light text-danger ms-1">{{ $stats['pending_complaints'] }}</span>
            @endif
        </a>
        <a href="{{ route('admin.analytics.index') }}" class="btn btn-dark">
            <i class="bi bi-bar-chart-line me-1"></i>Analytics &amp; Reports
        </a>
    </div>
>>>>>>> origin/main
</div>

<div class="row g-3 mb-4">
    <div class="col-md-2"><div class="card p-3 text-center"><div class="text-muted small">Total Users</div><div class="fs-4 fw-bold">{{ $stats['total_users'] }}</div></div></div>
    <div class="col-md-2"><div class="card p-3 text-center border-warning"><div class="text-muted small">Pending Drivers</div><div class="fs-4 fw-bold text-warning">{{ $stats['pending_drivers'] }}</div></div></div>
    <div class="col-md-2"><div class="card p-3 text-center"><div class="text-muted small">Approved Drivers</div><div class="fs-4 fw-bold text-success">{{ $stats['approved_drivers'] }}</div></div></div>
<<<<<<< HEAD
    <div class="col-md-2"><div class="card p-3 text-center"><div class="text-muted small">Pickup Points</div><div class="fs-4 fw-bold">{{ $stats['pickup_points'] }}</div></div></div>
    <div class="col-md-2"><div class="card p-3 text-center"><div class="text-muted small">Completed Trips</div><div class="fs-4 fw-bold text-success">{{ $stats['completed_trips'] }}</div></div></div>
    <div class="col-md-2"><div class="card p-3 text-center {{ $stats['flagged_ratings'] > 0 ? 'border-danger' : '' }}"><div class="text-muted small">Flagged Ratings</div><div class="fs-4 fw-bold {{ $stats['flagged_ratings'] > 0 ? 'text-danger' : 'text-secondary' }}">{{ $stats['flagged_ratings'] }}</div></div></div>
=======
    <div class="col-md-2"><div class="card p-3 text-center border-danger"><div class="text-muted small">Pending Complaints</div><div class="fs-4 fw-bold text-danger">{{ $stats['pending_complaints'] ?? 0 }}</div><a href="{{ route('admin.complaints.index') }}" class="small">Review →</a></div></div>
    <div class="col-md-2"><div class="card p-3 text-center"><div class="text-muted small">Completed Trips</div><div class="fs-4 fw-bold text-success">{{ $stats['completed_trips'] }}</div></div></div>
    <div class="col-md-2"><div class="card p-3 text-center"><div class="text-muted small">Logged Actions</div><div class="fs-4 fw-bold text-primary">{{ $stats['logged_admin_actions'] ?? 0 }}</div><a href="{{ route('admin.complaints.index') }}" class="small">Audit Log →</a></div></div>
>>>>>>> origin/main
</div>

{{-- Pending Driver Applications --}}
<div class="card mb-4">
    <div class="card-header"><i class="bi bi-shield-check me-2 text-warning"></i>Pending Driver Applications</div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Student</th>
                    <th>Student ID</th>
                    <th>License No.</th>
                    <th>Vehicle & Fuel Profile</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendingDrivers as $driver)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $driver->name }}</div>
                            <div class="small text-muted">{{ $driver->email }} • {{ $driver->phone }}</div>
                        </td>
                        <td><code>{{ $driver->student_id }}</code></td>
                        <td><code>{{ $driver->license_number }}</code></td>
                        <td>
                            @if($driver->vehicle)
                                <div>{{ $driver->vehicle->summary }}</div>
                                <div class="small text-muted">{{ $driver->vehicle->seat_capacity }} seats • {{ strtoupper($driver->vehicle->fuel_type) }} ({{ $driver->vehicle->fuel_efficiency_km_per_unit }} km/unit)</div>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <form method="POST" action="{{ route('admin.drivers.approve', $driver) }}">
                                    @csrf
                                    <button class="btn btn-success btn-sm">Approve</button>
                                </form>
                                <form method="POST" action="{{ route('admin.drivers.reject', $driver) }}" class="d-flex gap-1">
                                    @csrf
                                    <input type="text" name="rejection_reason" class="form-control form-control-sm" placeholder="Reason..." required style="width: 140px;">
                                    <button class="btn btn-outline-danger btn-sm">Reject</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No pending driver applications.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Predefined Pickup Points & Route Distances Management (Supports Module 2 Feature 2 without GPS) --}}
<div class="row g-4">
    <div class="col-md-5">
        <div class="card p-3">
            <h6 class="fw-bold mb-3">Add Predefined Pickup Point</h6>
            <form method="POST" action="{{ route('admin.pickup-points.store') }}">
                @csrf
                <div class="mb-2"><input type="text" name="name" class="form-control form-control-sm" placeholder="Point Name (e.g., Rampura Bridge)" required></div>
                <div class="mb-2"><input type="text" name="area" class="form-control form-control-sm" placeholder="Area (e.g., Rampura)" required></div>
                <div class="mb-2"><input type="text" name="landmark" class="form-control form-control-sm" placeholder="Nearby Landmark"></div>
                <div class="form-check mb-3">
                    <input type="checkbox" name="is_campus_gate" value="1" class="form-check-input" id="is_gate">
                    <label class="form-check-label small" for="is_gate">This is a BRACU Campus Gate</label>
                </div>
                <button class="btn btn-primary btn-sm w-100">Add Pickup Point</button>
            </form>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card p-3">
            <h6 class="fw-bold mb-3">Configure Predefined Route Distance & Toll</h6>
            <form method="POST" action="{{ route('admin.route-distances.store') }}" class="row g-2 mb-3">
                @csrf
                <div class="col-md-4">
                    <select name="from_point_id" class="form-select form-select-sm" required>
                        @foreach($pickupPoints as $p)
                            <option value="{{ $p->id }}">{{ $p->display_label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <select name="to_point_id" class="form-select form-select-sm" required>
                        @foreach($pickupPoints as $p)
                            <option value="{{ $p->id }}" @selected($p->is_campus_gate)>{{ $p->display_label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2"><input type="number" step="0.1" name="distance_km" class="form-control form-control-sm" placeholder="km" required></div>
                <div class="col-md-2"><input type="number" step="1" name="default_toll_bdt" class="form-control form-control-sm" placeholder="Toll ৳" value="0" required></div>
                <div class="col-12"><button class="btn btn-outline-primary btn-sm">Save Route Distance</button></div>
            </form>

            <div class="table-responsive" style="max-height: 220px; overflow-y: auto;">
                <table class="table table-sm mb-0 small">
                    <thead><tr><th>From</th><th>To</th><th>Distance</th><th>Default Toll</th></tr></thead>
                    <tbody>
                        @foreach($routeDistances as $rd)
                            <tr>
                                <td>{{ $rd->fromPoint->name }}</td>
                                <td>{{ $rd->toPoint->name }}</td>
                                <td><strong>{{ $rd->distance_km }} km</strong></td>
                                <td>৳{{ number_format($rd->default_toll_bdt, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<<<<<<< HEAD

{{-- Flagged Ratings & Fraud Detection Moderation --}}
<div class="card mt-4">
    <div class="card-header text-danger fw-semibold">
        <i class="bi bi-shield-exclamation me-2"></i>Flagged Ratings &amp; Fraud Detection Queue
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Rater → Ratee</th>
                    <th>Rating &amp; Comment</th>
                    <th>Fraud Risk Score</th>
                    <th>Detected Signals</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($flaggedRatings as $fr)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $fr->rater->name ?? 'Unknown' }} → {{ $fr->ratee->name ?? 'Unknown' }}</div>
                            <div class="small text-muted">Booking #{{ $fr->booking_id }} • IP: {{ $fr->ip_address ?? 'N/A' }}</div>
                        </td>
                        <td>
                            <div class="text-warning fw-bold">{{ $fr->stars }} ★</div>
                            <div class="small">{{ $fr->comment ?? 'No comment' }}</div>
                        </td>
                        <td><span class="badge bg-danger">{{ $fr->fraud_score }} / 100</span></td>
                        <td>
                            <ul class="small mb-0 ps-3">
                                @foreach($fr->fraud_reasons ?? [] as $reason)
                                    <li>{{ $reason }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <form method="POST" action="{{ route('admin.ratings.approve', $fr) }}">
                                    @csrf
                                    <button class="btn btn-success btn-sm">Approve</button>
                                </form>
                                <form method="POST" action="{{ route('admin.ratings.reject', $fr) }}">
                                    @csrf
                                    <button class="btn btn-outline-danger btn-sm">Reject</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No suspicious ratings flagged for review.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
=======
>>>>>>> origin/main
@endsection
