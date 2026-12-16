@extends('layouts.app')
@section('title', 'Admin Dashboard — Bracu Ride Share')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Administrator Dashboard</h3>
        <p class="text-muted small mb-0">Review driver applications, maintain predefined pickup areas &amp; distances, monitor trust scores, and moderate ratings &amp; complaints.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('trust.index') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-shield-check me-1"></i>Trust Score Monitor
        </a>
        <a href="{{ route('admin.complaints.index') }}" class="btn btn-danger btn-sm">
            <i class="bi bi-flag-fill me-1"></i>Complaints &amp; Action Logs
            @if(($stats['pending_complaints'] ?? 0) > 0)
                <span class="badge bg-light text-danger ms-1">{{ $stats['pending_complaints'] }}</span>
            @endif
        </a>
        <a href="{{ route('admin.analytics.index') }}" class="btn btn-dark btn-sm">
            <i class="bi bi-bar-chart-line me-1"></i>Analytics &amp; Reports
        </a>
    </div>
</div>

<div class="row row-cols-2 row-cols-md-5 g-3 mb-4">
    <div class="col">
        <div class="card p-3 text-center h-100">
            <div class="text-muted small">Total Users</div>
            <div class="fs-4 fw-bold mt-1">{{ $stats['total_users'] }}</div>
        </div>
    </div>
    <div class="col">
        <div class="card p-3 text-center border border-warning h-100">
            <div class="text-muted small">Pending Drivers</div>
            <div class="fs-4 fw-bold text-warning mt-1">{{ $stats['pending_drivers'] }}</div>
        </div>
    </div>
    <div class="col">
        <div class="card p-3 text-center h-100">
            <div class="text-muted small">Approved Drivers</div>
            <div class="fs-4 fw-bold text-success mt-1">{{ $stats['approved_drivers'] }}</div>
        </div>
    </div>
    <div class="col">
        <div class="card p-3 text-center h-100">
            <div class="text-muted small">Pickup Points</div>
            <div class="fs-4 fw-bold mt-1">{{ $stats['pickup_points'] }}</div>
        </div>
    </div>
    <div class="col">
        <div class="card p-3 text-center h-100">
            <div class="text-muted small">Route Pairs</div>
            <div class="fs-4 fw-bold mt-1">{{ $stats['route_pairs'] }}</div>
        </div>
    </div>
    <div class="col">
        <div class="card p-3 text-center h-100">
            <div class="text-muted small">Active Rides</div>
            <div class="fs-4 fw-bold text-primary mt-1">{{ $stats['active_rides'] }}</div>
        </div>
    </div>
    <div class="col">
        <div class="card p-3 text-center h-100">
            <div class="text-muted small">Completed Trips</div>
            <div class="fs-4 fw-bold text-success mt-1">{{ $stats['completed_trips'] }}</div>
        </div>
    </div>
    <div class="col">
        <div class="card p-3 text-center h-100 {{ $stats['flagged_ratings'] > 0 ? 'border border-danger' : '' }}">
            <div class="text-muted small">Flagged Ratings</div>
            <div class="fs-4 fw-bold mt-1 {{ $stats['flagged_ratings'] > 0 ? 'text-danger' : 'text-secondary' }}">{{ $stats['flagged_ratings'] }}</div>
        </div>
    </div>
    <div class="col">
        <div class="card p-3 text-center border border-danger h-100">
            <div class="text-muted small">Pending Complaints</div>
            <div class="fs-4 fw-bold text-danger mt-1">{{ $stats['pending_complaints'] ?? 0 }}</div>
            <a href="{{ route('admin.complaints.index') }}" class="small">Review &rarr;</a>
        </div>
    </div>
    <div class="col">
        <div class="card p-3 text-center h-100">
            <div class="text-muted small">Logged Actions</div>
            <div class="fs-4 fw-bold text-primary mt-1">{{ $stats['logged_admin_actions'] ?? 0 }}</div>
            <a href="{{ route('admin.complaints.index') }}" class="small">Audit Log &rarr;</a>
        </div>
    </div>
</div>

{{-- Pending Driver Applications --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-shield-check me-2 text-warning"></i>Pending Driver Applications</span>
        <span class="badge bg-warning text-dark">{{ $pendingDrivers->count() }} Pending</span>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Student</th>
                    <th>Student ID</th>
                    <th>License No.</th>
                    <th>Vehicle &amp; Fuel Profile</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendingDrivers as $driver)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $driver->name }}</div>
                            <div class="small text-muted">{{ $driver->email }} &bull; {{ $driver->phone }}</div>
                        </td>
                        <td><code>{{ $driver->student_id }}</code></td>
                        <td><code>{{ $driver->license_number }}</code></td>
                        <td>
                            @if($driver->vehicle)
                                <div>{{ $driver->vehicle->summary }}</div>
                                <div class="small text-muted">{{ $driver->vehicle->seat_capacity }} seats &bull; {{ strtoupper($driver->vehicle->fuel_type) }} ({{ $driver->vehicle->fuel_efficiency_km_per_unit }} km/unit)</div>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-2">
                                <form method="POST" action="{{ route('admin.drivers.approve', $driver) }}">
                                    @csrf
                                    <button class="btn btn-success btn-sm">Approve</button>
                                </form>
                                <form method="POST" action="{{ route('admin.drivers.reject', $driver) }}" class="d-flex gap-1">
                                    @csrf
                                    <input type="text" name="rejection_reason" class="form-control form-control-sm" placeholder="Reason..." required style="min-width: 140px;">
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

{{-- Predefined Areas, Pickup Points, Route Distances & Driver Overview --}}
<div class="row g-4">
    <div class="col-lg-5 d-flex flex-column gap-4">
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-map me-2 text-primary"></i>Manage Areas</h6>
                <span class="badge bg-light text-dark border">{{ $areas->count() }}</span>
            </div>
            <form method="POST" action="{{ route('admin.areas.store') }}" class="d-flex gap-2 mb-3">
                @csrf
                <input type="text" name="name" class="form-control form-control-sm" placeholder="Area name" required maxlength="100">
                <button class="btn btn-outline-primary btn-sm text-nowrap">Add area</button>
            </form>
            <div style="max-height: 240px; overflow-y: auto;">
                @forelse($areas as $area)
                    <div class="d-flex gap-2 align-items-center mb-2">
                        <form method="POST" action="{{ route('admin.areas.update', $area) }}" class="d-flex gap-2 flex-grow-1">
                            @csrf @method('PUT')
                            <input type="text" name="name" value="{{ $area->name }}" class="form-control form-control-sm" required maxlength="100" aria-label="Area name">
                            <button class="btn btn-outline-secondary btn-sm">Save</button>
                        </form>
                        <form method="POST" action="{{ route('admin.areas.destroy', $area) }}" onsubmit="return confirm('Delete this area? It must have no pickup points.')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm" aria-label="Delete {{ $area->name }}">Delete</button>
                        </form>
                    </div>
                @empty
                    <p class="small text-muted mb-0">No areas configured yet.</p>
                @endforelse
            </div>
        </div>

        <div class="card p-3">
            <h6 class="fw-bold mb-3"><i class="bi bi-geo-alt-fill me-2 text-primary"></i>Add Approved Pickup Point</h6>
            <form method="POST" action="{{ route('admin.pickup-points.store') }}">
                @csrf
                <div class="mb-2">
                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Point Name (e.g., Rampura Bridge)" required>
                </div>
                <div class="mb-2">
                    <select name="area_id" class="form-select form-select-sm" required>
                        <option value="">Select area</option>
                        @foreach($areas as $area)
                            <option value="{{ $area->id }}">{{ $area->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <input type="text" name="landmark" class="form-control form-control-sm" placeholder="Nearby Landmark">
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" name="is_campus_gate" value="1" class="form-check-input" id="is_gate">
                    <label class="form-check-label small" for="is_gate">This is a BRACU Campus Gate</label>
                </div>
                <button class="btn btn-primary btn-sm w-100">Add Pickup Point</button>
            </form>
        </div>

        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-people me-2 text-primary"></i>All Drivers &amp; Trust Status</h6>
                <span class="badge bg-light text-dark border">{{ $allDrivers->count() }}</span>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Driver</th>
                            <th>Status</th>
                            <th>Trust</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($allDrivers as $driver)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $driver->name }}</div>
                                    <div class="text-muted">{{ $driver->vehicle->plate_number ?? 'No vehicle' }}</div>
                                </td>
                                <td>
                                    <span class="badge text-uppercase {{ $driver->driver_status === 'approved' ? 'bg-success' : ($driver->driver_status === 'pending' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                        {{ $driver->driver_status }}
                                    </span>
                                </td>
                                <td>
                                    <strong>{{ number_format($driver->trust_score, 1) }}</strong>
                                    @if($driver->isTrustedVerified())
                                        <span class="badge bg-success ms-1">Verified</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">No drivers registered yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-7 d-flex flex-column gap-4">
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-signpost-split me-2 text-primary"></i>Configure Predefined Route Distance &amp; Toll</h6>
                <span class="badge bg-light text-dark border">{{ $routeDistances->count() }} Routes</span>
            </div>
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

            <div class="table-responsive" style="max-height: 260px; overflow-y: auto;">
                <table class="table table-sm align-middle mb-0 small">
                    <thead class="table-light"><tr><th>From</th><th>To</th><th>Distance</th><th>Default Toll</th></tr></thead>
                    <tbody>
                        @forelse($routeDistances as $rd)
                            <tr>
                                <td>{{ $rd->fromPoint->name }}</td>
                                <td>{{ $rd->toPoint->name }}</td>
                                <td><strong>{{ $rd->distance_km }} km</strong></td>
                                <td>৳{{ number_format($rd->default_toll_bdt, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">No routes configured yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-pin-map-fill me-2 text-primary"></i>Approved Pickup Points</h6>
                <span class="badge bg-light text-dark border">{{ $pickupPoints->count() }} Points</span>
            </div>
            <div style="max-height: 400px; overflow-y: auto;">
                @forelse($pickupPoints as $point)
                    <div class="border-bottom py-2">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <span class="fw-semibold small">{{ $point->name }}</span>
                                <span class="badge bg-light text-dark border ms-1">{{ $point->areaRecord?->name ?? $point->area }}</span>
                                @if($point->is_campus_gate)
                                    <span class="badge bg-primary ms-1">Campus Gate</span>
                                @endif
                                @if($point->landmark)
                                    <div class="small text-muted">{{ $point->landmark }}</div>
                                @endif
                            </div>
                            <form method="POST" action="{{ route('admin.pickup-points.destroy', $point) }}" onsubmit="return confirm('Delete this pickup point?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-link btn-sm text-danger p-0 text-decoration-none">Delete point</button>
                            </form>
                        </div>
                        <details class="mt-1">
                            <summary class="small text-primary" style="cursor: pointer;">Edit point</summary>
                            <form method="POST" action="{{ route('admin.pickup-points.update', $point) }}" class="row g-2 align-items-end mt-1 pt-2 border-top">
                                @csrf @method('PUT')
                                <div class="col-md-6"><label class="form-label small mb-1">Name</label><input name="name" value="{{ $point->name }}" class="form-control form-control-sm" required></div>
                                <div class="col-md-6"><label class="form-label small mb-1">Area</label><select name="area_id" class="form-select form-select-sm" required>@foreach($areas as $area)<option value="{{ $area->id }}" @selected($point->area_id === $area->id)>{{ $area->name }}</option>@endforeach</select></div>
                                <div class="col-md-7"><label class="form-label small mb-1">Nearby landmark</label><input name="landmark" value="{{ $point->landmark }}" class="form-control form-control-sm"></div>
                                <div class="col-md-5 d-flex align-items-center justify-content-between gap-2">
                                    <div class="form-check"><input type="checkbox" name="is_campus_gate" value="1" class="form-check-input" id="gate-{{ $point->id }}" @checked($point->is_campus_gate)><label class="form-check-label small" for="gate-{{ $point->id }}">Campus gate</label></div>
                                    <button class="btn btn-outline-secondary btn-sm">Save</button>
                                </div>
                            </form>
                        </details>
                    </div>
                @empty
                    <p class="small text-muted mb-0">No pickup points configured yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
{{-- Flagged Ratings & Fraud Detection Moderation --}}
<div class="card mt-4">
    <div class="card-header text-danger fw-semibold">
        <i class="bi bi-shield-exclamation me-2"></i>Flagged Ratings &amp; Fraud Detection Queue
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Rater &rarr; Ratee</th>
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
                            <div class="fw-semibold">{{ $fr->rater->name ?? 'Unknown' }} &rarr; {{ $fr->ratee->name ?? 'Unknown' }}</div>
                            <div class="small text-muted">Booking #{{ $fr->booking_id }} &bull; IP: {{ $fr->ip_address ?? 'N/A' }}</div>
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
@endsection
