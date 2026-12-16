@extends('layouts.app')
@section('title', 'Ride Search & Filter — Bracu Ride Share')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="fw-bold mb-0"><i class="bi bi-search text-primary me-2"></i>Ride Search &amp; Filter</h3>
        <small class="text-muted">Only future open rides with available seats appear</small>
    </div>
    <span class="badge bg-primary">{{ $rides->count() }} {{ Str::plural('Ride', $rides->count()) }} Found</span>
</div>

<div class="card p-3 mb-4">
    <form action="{{ route('ride-search.index') }}" method="GET">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label small">Pickup Point / Area</label>
                <input type="text" name="pickup_point" class="form-control form-control-sm"
                       placeholder="e.g. Mirpur-10" value="{{ old('pickup_point', $filters['pickup_point'] ?? '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Destination</label>
                <input type="text" name="destination" class="form-control form-control-sm"
                       placeholder="e.g. BRACU" value="{{ old('destination', $filters['destination'] ?? '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Date</label>
                <input type="date" name="date" class="form-control form-control-sm"
                       value="{{ old('date', $filters['date'] ?? '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Time (+/- 2h window)</label>
                <input type="time" name="time" class="form-control form-control-sm"
                       value="{{ old('time', $filters['time'] ?? '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Seats Needed</label>
                <input type="number" name="min_seats" min="1" max="8" class="form-control form-control-sm"
                       placeholder="e.g. 1" value="{{ old('min_seats', $filters['min_seats'] ?? '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Max Price (৳)</label>
                <input type="number" name="max_price" min="0" class="form-control form-control-sm"
                       placeholder="e.g. 150" value="{{ old('max_price', $filters['max_price'] ?? '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Min Driver Rating</label>
                <input type="number" name="min_rating" step="0.1" min="0" max="5" class="form-control form-control-sm"
                       placeholder="e.g. 4.5" value="{{ old('min_rating', $filters['min_rating'] ?? '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Gender Preference</label>
                <select name="gender_preference" class="form-select form-select-sm">
                    <option value="any" @selected(old('gender_preference', $filters['gender_preference'] ?? 'any') === 'any')>Any</option>
                    <option value="male" @selected(old('gender_preference', $filters['gender_preference'] ?? '') === 'male')>Male</option>
                    <option value="female" @selected(old('gender_preference', $filters['gender_preference'] ?? '') === 'female')>Female</option>
                </select>
            </div>
        </div>

        <div class="mt-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm">
                <i class="bi bi-search me-1"></i>Search Rides
            </button>
            <a href="{{ route('ride-search.index') }}" class="btn btn-outline-secondary btn-sm">Reset Filters</a>
        </div>
    </form>
</div>

<div class="card p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">
            <i class="bi bi-car-front-fill text-primary me-1"></i>
            {{ $hasFilters ? 'Matching Rides' : 'All Upcoming Available Rides' }}
        </h6>
        <span class="badge bg-secondary">{{ $rides->count() }} {{ Str::plural('Record', $rides->count()) }}</span>
    </div>

    @if($rides->isEmpty())
        <p class="text-muted small mb-0">No future rides with available seats matched your search. Try widening your filters.</p>
    @else
        <div class="row g-3">
            @foreach($rides as $ride)
                <div class="col-md-6">
                    <div class="card p-3 h-100 bg-light">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h6 class="fw-bold mb-0">{{ $ride->pickup_point }} &rarr; {{ $ride->destination }}</h6>
<<<<<<< HEAD
                                <small class="text-muted">Driver: <strong>{{ $ride->driver_name }}</strong> | {{ $ride->vehicle_info }}</small>
=======
                                <small class="text-muted">
                                    Driver: <strong>{{ $ride->driver_name }}</strong>
                                    @if($ride->driver_verified)
                                        <span class="badge bg-success ms-1"><i class="bi bi-patch-check-fill me-1"></i>Verified</span>
                                    @endif
                                    | Plate: <code>{{ $ride->vehicle_plate }}</code>
                                </small>
>>>>>>> origin/main
                            </div>
                            <span class="badge badge-nonprofit">৳{{ number_format($ride->price_per_seat, 2) }}/seat</span>
                        </div>
                        <div class="d-flex flex-wrap gap-1 mt-2">
                            <span class="badge bg-white text-dark border"><i class="bi bi-calendar me-1"></i>{{ $ride->departure_time->format('d M Y, h:i A') }}</span>
                            <span class="badge bg-white text-dark border"><i class="bi bi-person-check me-1"></i>{{ $ride->available_seats }}/{{ $ride->total_seats }} seats</span>
                            <span class="badge bg-white text-dark border"><i class="bi bi-star-fill text-warning me-1"></i>{{ number_format($ride->driver_rating, 2) }}</span>
                            <span class="badge bg-white text-dark border"><i class="bi bi-gender-ambiguous me-1"></i>{{ ucfirst($ride->gender_preference) }}</span>
                        </div>
                        <div class="mt-2 small text-muted">
                            Nearby Areas: {{ !empty($ride->nearby_areas) ? implode(', ', $ride->nearby_areas) : 'None listed' }}
                        </div>
                        <div class="mt-2">
                            <a href="{{ route('rides.index') }}" class="btn btn-outline-primary btn-sm">View &amp; Book in Rides</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
