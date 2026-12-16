@extends('layouts.app')
@section('title', 'Analytics & Reports — Bracu Ride Share')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-0">Analytics & Reports Dashboard</h3>
        <span class="text-muted small">Platform activity, popular pickup points, peak departure hours, and CSV exports</span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.analytics.export', array_merge(request()->query(), ['type' => 'rides_per_area'])) }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-download me-1"></i>Rides per Area (CSV)
        </a>
        <a href="{{ route('admin.analytics.export', array_merge(request()->query(), ['type' => 'new_drivers_per_month'])) }}" class="btn btn-outline-success btn-sm">
            <i class="bi bi-download me-1"></i>New Drivers/Month (CSV)
        </a>
    </div>
</div>

<form method="GET" action="{{ route('admin.analytics.index') }}" class="card p-3 mb-4">
    <div class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Start Date</label>
            <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">End Date</label>
            <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Area</label>
            <select name="area" class="form-select form-select-sm">
                <option value="">All Areas</option>
                @foreach($areas as $a)
                    <option value="{{ $a }}" @selected($area === $a)>{{ $a }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm w-100">Apply Filters</button>
            <a href="{{ route('admin.analytics.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </div>
    </div>
</form>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card p-3"><div class="text-muted small">Total Users</div><div class="fs-4 fw-bold">{{ $summary['total_users'] }}</div></div></div>
    <div class="col-md-3"><div class="card p-3"><div class="text-muted small">Active Rides</div><div class="fs-4 fw-bold text-primary">{{ $summary['active_rides'] }}</div></div></div>
    <div class="col-md-3"><div class="card p-3"><div class="text-muted small">Completed Trips</div><div class="fs-4 fw-bold text-success">{{ $summary['completed_trips'] }}</div></div></div>
    <div class="col-md-3"><div class="card p-3"><div class="text-muted small">Approved Drivers</div><div class="fs-4 fw-bold text-info">{{ $summary['approved_drivers'] }}</div></div></div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card p-3 h-100">
            <h6 class="fw-bold mb-3">Popular Pickup Points</h6>
            <canvas id="pickupPointsChart"></canvas>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-3 h-100">
            <h6 class="fw-bold mb-3">Peak Departure Hours</h6>
            <canvas id="peakHoursChart"></canvas>
        </div>
    </div>
    <div class="col-12">
        <div class="card p-3">
            <h6 class="fw-bold mb-3">New Drivers Per Month</h6>
            <canvas id="newDriversChart" height="80"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById('pickupPointsChart'), {
        type: 'bar',
        data: {
            labels: @json($popularPickupPoints->pluck('point_name')),
            datasets: [{
                label: 'Rides',
                data: @json($popularPickupPoints->pluck('total')),
                backgroundColor: '#0d6efd'
            }]
        },
        options: { scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });

    new Chart(document.getElementById('peakHoursChart'), {
        type: 'line',
        data: {
            labels: @json($peakHours->pluck('hour')->map(fn($h) => $h . ':00')),
            datasets: [{
                label: 'Departures',
                data: @json($peakHours->pluck('total')),
                borderColor: '#198754',
                backgroundColor: 'rgba(25, 135, 84, 0.15)',
                fill: true,
                tension: 0.3
            }]
        },
        options: { scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });

    new Chart(document.getElementById('newDriversChart'), {
        type: 'bar',
        data: {
            labels: @json($newDriversPerMonth->pluck('month')),
            datasets: [{
                label: 'New Drivers',
                data: @json($newDriversPerMonth->pluck('total')),
                backgroundColor: '#6f42c1'
            }]
        },
        options: { scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
</script>
@endsection
