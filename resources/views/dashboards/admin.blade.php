@extends('layouts.app')
@section('title', 'Admin Dashboard — Bracu Ride Share')

@section('content')
<h3 class="fw-bold mb-4">Administrator Dashboard</h3>

<div class="row g-3 mb-4">
    <div class="col-md-2"><div class="card p-3 text-center"><div class="text-muted small">Total Users</div><div class="fs-4 fw-bold">{{ $stats['total_users'] }}</div></div></div>
    <div class="col-md-2"><div class="card p-3 text-center border-warning"><div class="text-muted small">Pending Drivers</div><div class="fs-4 fw-bold text-warning">{{ $stats['pending_drivers'] }}</div></div></div>
    <div class="col-md-2"><div class="card p-3 text-center"><div class="text-muted small">Approved Drivers</div><div class="fs-4 fw-bold text-success">{{ $stats['approved_drivers'] }}</div></div></div>
    <div class="col-md-2"><div class="card p-3 text-center"><div class="text-muted small">Pickup Points</div><div class="fs-4 fw-bold">{{ $stats['pickup_points'] }}</div></div></div>
    <div class="col-md-2"><div class="card p-3 text-center"><div class="text-muted small">Route Pairs</div><div class="fs-4 fw-bold">{{ $stats['route_pairs'] }}</div></div></div>
    <div class="col-md-2"><div class="card p-3 text-center"><div class="text-muted small">Active Rides</div><div class="fs-4 fw-bold text-primary">{{ $stats['active_rides'] }}</div></div></div>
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
            <h6 class="fw-bold mb-3">Manage Areas</h6>
            <form method="POST" action="{{ route('admin.areas.store') }}" class="d-flex gap-2 mb-3">
                @csrf
                <input type="text" name="name" class="form-control form-control-sm" placeholder="Area name" required maxlength="100">
                <button class="btn btn-outline-primary btn-sm text-nowrap">Add area</button>
            </form>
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
                <p class="small text-muted">No areas configured yet.</p>
            @endforelse

            <hr>
            <h6 class="fw-bold mb-3">Add Approved Pickup Point</h6>
            <form method="POST" action="{{ route('admin.pickup-points.store') }}">
                @csrf
                <div class="mb-2"><input type="text" name="name" class="form-control form-control-sm" placeholder="Point Name (e.g., Rampura Bridge)" required></div>
                <div class="mb-2">
                    <select name="area_id" class="form-select form-select-sm" required>
                        <option value="">Select area</option>
                        @foreach($areas as $area)
                            <option value="{{ $area->id }}">{{ $area->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2"><input type="text" name="landmark" class="form-control form-control-sm" placeholder="Nearby Landmark"></div>
                <div class="form-check mb-3">
                    <input type="checkbox" name="is_campus_gate" value="1" class="form-check-input" id="is_gate">
                    <label class="form-check-label small" for="is_gate">This is a BRACU Campus Gate</label>
                </div>
                <button class="btn btn-primary btn-sm w-100">Add Pickup Point</button>
            </form>

            <hr>
            <h6 class="fw-bold mb-3">Approved Pickup Points</h6>
            @forelse($pickupPoints as $point)
                <div class="border-bottom py-2">
                    <form method="POST" action="{{ route('admin.pickup-points.update', $point) }}" class="row g-2 align-items-end">
                        @csrf @method('PUT')
                        <div class="col-6"><label class="form-label small mb-1">Name</label><input name="name" value="{{ $point->name }}" class="form-control form-control-sm" required></div>
                        <div class="col-6"><label class="form-label small mb-1">Area</label><select name="area_id" class="form-select form-select-sm" required>@foreach($areas as $area)<option value="{{ $area->id }}" @selected($point->area_id === $area->id)>{{ $area->name }}</option>@endforeach</select></div>
                        <div class="col-7"><label class="form-label small mb-1">Nearby landmark</label><input name="landmark" value="{{ $point->landmark }}" class="form-control form-control-sm"></div>
                        <div class="col-5 d-flex align-items-center justify-content-between gap-2">
                            <div class="form-check"><input type="checkbox" name="is_campus_gate" value="1" class="form-check-input" id="gate-{{ $point->id }}" @checked($point->is_campus_gate)><label class="form-check-label small" for="gate-{{ $point->id }}">Campus gate</label></div>
                            <button class="btn btn-outline-secondary btn-sm">Save</button>
                        </div>
                    </form>
                    <form method="POST" action="{{ route('admin.pickup-points.destroy', $point) }}" class="mt-1" onsubmit="return confirm('Delete this pickup point?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-link btn-sm text-danger p-0">Delete point</button>
                    </form>
                </div>
            @empty
                <p class="small text-muted">No pickup points configured yet.</p>
            @endforelse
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
@endsection
