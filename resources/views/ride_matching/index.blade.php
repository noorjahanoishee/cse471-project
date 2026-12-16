@extends('layouts.app')
@section('title', 'Smart Ride Matching & Ranking — Bracu Ride Share')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="fw-bold mb-0"><i class="bi bi-stars text-success me-2"></i>Smart Ride Matching &amp; Ranking</h3>
        <small class="text-muted">Scores and ranks rides using Pickup, Nearby Areas, Time, Rating, and Remaining Seats</small>
    </div>
    @isset($matches)
        <span class="badge bg-success">{{ $matches->count() }} Ranked {{ Str::plural('Match', $matches->count()) }}</span>
    @endisset
</div>

<div class="card p-3 mb-4">
    <h6 class="fw-bold mb-3"><i class="bi bi-sliders text-success me-1"></i>Match Preferences</h6>
    <form id="rideMatchWebForm" action="{{ route('ride-matching.match') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label small">Pickup Point</label>
                <input type="text" name="pickup_point" class="form-control form-control-sm @error('pickup_point') is-invalid @enderror"
                       value="{{ old('pickup_point', $criteria['pickup_point'] ?? 'Mirpur-10') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small">Destination</label>
                <input type="text" name="destination" class="form-control form-control-sm @error('destination') is-invalid @enderror"
                       value="{{ old('destination', $criteria['destination'] ?? 'BRACU Merul Badda') }}" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Date</label>
                <input type="date" name="date" class="form-control form-control-sm @error('date') is-invalid @enderror"
                       value="{{ old('date', $criteria['date'] ?? $defaultDate) }}" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Preferred Time</label>
                <input type="time" name="time" class="form-control form-control-sm @error('time') is-invalid @enderror"
                       value="{{ old('time', $criteria['time'] ?? '08:30') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small">Nearby Areas (comma-separated)</label>
                <input type="text" id="nearby_areas_text" class="form-control form-control-sm"
                       value="{{ implode(', ', old('nearby_areas', $criteria['nearby_areas'] ?? ['Kazipara', 'Shewrapara'])) }}"
                       placeholder="e.g. Kazipara, Shewrapara">
                <div id="nearbyAreasInputs"></div>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Seats Needed</label>
                <input type="number" name="seats_needed" min="1" max="6" class="form-control form-control-sm"
                       value="{{ old('seats_needed', $criteria['seats_needed'] ?? 1) }}">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-success btn-sm w-100">
                    <i class="bi bi-magic me-1"></i>Run Smart Match
                </button>
            </div>
        </div>
    </form>
</div>

@isset($matches)
<div class="card p-3 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0"><i class="bi bi-trophy-fill text-success me-1"></i>Ranked Match Results</h6>
        @isset($log)
            <span class="badge bg-info text-dark">Match Log #{{ $log->id }}</span>
        @endisset
    </div>

    @if($matches->isEmpty())
        <p class="text-muted small mb-0">No upcoming rides matched this date and destination.</p>
    @else
        @foreach($matches as $index => $item)
            @php
                $ride = $item['ride'];
                $b = $item['score_breakdown'];
            @endphp
            <div class="card p-3 mb-3 {{ $index === 0 ? 'border-success border-2 bg-light' : '' }}">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        @if($index === 0)
                            <span class="badge bg-success mb-1"><i class="bi bi-award-fill me-1"></i>Best Match (#1)</span>
                        @else
                            <span class="badge bg-secondary mb-1">Rank #{{ $index + 1 }}</span>
                        @endif
<<<<<<< HEAD
                        <h6 class="fw-bold mb-0">{{ $ride->driver_name }} &mdash; {{ $ride->pickup_point }} &rarr; {{ $ride->destination }}</h6>
                        <small class="text-muted">
=======
                        <h6 class="fw-bold mb-0">
                            {{ $ride->driver_name }}
                            @if($ride->driver_verified)
                                <span class="badge bg-success ms-1"><i class="bi bi-patch-check-fill me-1"></i>Verified</span>
                            @endif
                            &mdash; {{ $ride->pickup_point }} &rarr; {{ $ride->destination }}
                        </h6>
                        <small class="text-muted">
                            Plate: <code>{{ $ride->vehicle_plate }}</code> |
>>>>>>> origin/main
                            {{ $ride->departure_time->format('d M Y, h:i A') }} |
                            ৳{{ number_format($ride->price_per_seat, 2) }}/seat |
                            Seats Left: {{ $ride->available_seats }} |
                            Rating: {{ number_format($ride->driver_rating, 2) }}
                        </small>
                    </div>
                    <div class="text-end">
                        <small class="text-muted d-block">Match Score</small>
                        <span class="fs-4 fw-bold text-success">{{ $item['match_score'] }} <small class="fs-6 text-muted">/ 100</small></span>
                    </div>
                </div>

                <div class="row g-2 small">
                    <div class="col">
                        <div class="p-2 bg-white border rounded">
                            <div class="text-muted">Pickup Stop</div>
                            <strong>{{ $b['pickup_stop_match'] }} / 35</strong>
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-2 bg-white border rounded">
                            <div class="text-muted">Nearby Area</div>
                            <strong>{{ $b['nearby_area_match'] }} / 20</strong>
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-2 bg-white border rounded">
                            <div class="text-muted">Time Diff</div>
                            <strong>{{ $b['time_difference'] }} / 20</strong>
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-2 bg-white border rounded">
                            <div class="text-muted">Driver Rating</div>
                            <strong>{{ $b['driver_rating'] }} / 15</strong>
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-2 bg-white border rounded">
                            <div class="text-muted">Seats Left</div>
                            <strong>{{ $b['seats_remaining'] }} / 10</strong>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>
@endisset

<div class="card p-3">
    <h6 class="fw-bold mb-3"><i class="bi bi-clock-history text-primary me-1"></i>Recent Match Logs</h6>
    @if($history->isEmpty())
        <p class="text-muted small mb-0">No match logs yet. Run a match above to see the ranking history.</p>
    @else
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Route</th>
                        <th>Date &amp; Time</th>
                        <th>Results</th>
                        <th>Top Score</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($history as $item)
                    <tr>
                        <td>#{{ $item->id }}</td>
                        <td>{{ $item->pickup_point }} &rarr; {{ $item->destination }}</td>
                        <td>{{ $item->preferred_date }} at {{ substr($item->preferred_time, 0, 5) }}</td>
                        <td>{{ $item->results_count }}</td>
                        <td class="fw-bold text-success">{{ $item->top_score !== null ? $item->top_score . ' / 100' : 'N/A' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@push('scripts')
<script>
document.getElementById('rideMatchWebForm')?.addEventListener('submit', function () {
    const container = document.getElementById('nearbyAreasInputs');
    container.innerHTML = '';
    const raw = document.getElementById('nearby_areas_text').value || '';
    raw.split(',').map(s => s.trim()).filter(Boolean).forEach(area => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'nearby_areas[]';
        input.value = area;
        container.appendChild(input);
    });
});
</script>
@endpush
@endsection
