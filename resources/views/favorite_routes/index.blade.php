@extends('layouts.app')
@section('title', 'Favorite Routes & Quick Booking — Bracu Ride Share')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="fw-bold mb-0"><i class="bi bi-bookmark-star-fill text-primary me-2"></i>Favorite Routes &amp; Quick Booking</h3>
        <small class="text-muted">Save frequent BRACU commute routes, search in one click, and book fast</small>
    </div>
    <span class="badge bg-primary">{{ $routes->count() }} {{ Str::plural('Route', $routes->count()) }}</span>
</div>

{{-- Add Favorite Route Form --}}
<div class="card p-3 mb-4">
    <h6 class="fw-bold mb-3"><i class="bi bi-plus-circle-fill text-primary me-1"></i>Add Favorite Route</h6>
    <form action="{{ route('favorite-routes.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label small">Route Label</label>
                <input type="text" name="label" class="form-control form-control-sm @error('label') is-invalid @enderror"
                       placeholder="e.g. Morning Class Route" value="{{ old('label') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small">Pickup Point</label>
                <input type="text" name="pickup_point" class="form-control form-control-sm @error('pickup_point') is-invalid @enderror"
                       placeholder="e.g. Mirpur-10" value="{{ old('pickup_point') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small">Destination</label>
                <input type="text" name="destination" class="form-control form-control-sm @error('destination') is-invalid @enderror"
                       placeholder="e.g. BRACU Merul Badda" value="{{ old('destination', 'BRACU Merul Badda') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small">Preferred Time</label>
                <input type="time" name="preferred_time" class="form-control form-control-sm"
                       value="{{ old('preferred_time', '08:30') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label small">Gender Preference</label>
                <select name="preferred_gender" class="form-select form-select-sm">
                    <option value="any" @selected(old('preferred_gender', 'any') === 'any')>Any</option>
                    <option value="male" @selected(old('preferred_gender') === 'male')>Male</option>
                    <option value="female" @selected(old('preferred_gender') === 'female')>Female</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small">Default Seats</label>
                <input type="number" name="default_seats" min="1" max="6" class="form-control form-control-sm"
                       value="{{ old('default_seats', 1) }}">
            </div>
        </div>
        <div class="mt-3">
            <button type="submit" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i>Save Favorite Route
            </button>
        </div>
    </form>
</div>

{{-- Quick Search Results --}}
@isset($selectedRoute)
<div class="card p-3 mb-4 border-success border-2">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold text-success mb-0">
            <i class="bi bi-lightning-charge-fill me-1"></i>Quick Search Results for "{{ $selectedRoute->label }}"
        </h6>
        <span class="badge bg-success">{{ $matchingRides->count() }} {{ Str::plural('Ride', $matchingRides->count()) }}</span>
    </div>

    @if($matchingRides->isEmpty())
        <p class="text-muted small mb-0">No upcoming rides with available seats matched this route.</p>
    @else
        <div class="row g-3">
            @foreach($matchingRides as $ride)
                <div class="col-md-6">
                    <div class="card p-3 h-100 bg-light">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <div class="fw-bold">{{ $ride->driver_name }}</div>
                                <small class="text-muted">
                                    <i class="bi bi-star-fill text-warning me-1"></i>{{ number_format($ride->driver_rating, 2) }} | {{ $ride->vehicle_info }}
                                </small>
                            </div>
                            <span class="badge badge-nonprofit">৳{{ number_format($ride->price_per_seat, 2) }}/seat</span>
                        </div>
                        <p class="small mb-2">
                            <i class="bi bi-geo-alt text-primary me-1"></i>{{ $ride->pickup_point }} &rarr; {{ $ride->destination }}<br>
                            <i class="bi bi-calendar-event text-info me-1"></i>{{ $ride->departure_time->format('d M Y, h:i A') }}<br>
                            <i class="bi bi-person-check text-success me-1"></i>Available Seats: <strong>{{ $ride->available_seats }}</strong> | Gender: {{ ucfirst($ride->gender_preference) }}
                        </p>
                        <form action="{{ route('quick-bookings.store') }}" method="POST" class="d-flex gap-2 align-items-center">
                            @csrf
                            <input type="hidden" name="ride_id" value="{{ $ride->id }}">
                            <input type="hidden" name="favorite_route_id" value="{{ $selectedRoute->id }}">
                            <input type="hidden" name="pickup_stop" value="{{ $selectedRoute->pickup_point }}">
                            <input type="number" name="seats_booked" min="1" max="{{ $ride->available_seats }}"
                                   value="{{ min($selectedRoute->default_seats, $ride->available_seats) }}"
                                   class="form-control form-control-sm" style="width: 75px;">
                            <button type="submit" class="btn btn-success btn-sm flex-grow-1">
                                <i class="bi bi-check2-circle me-1"></i>Quick Book
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endisset

{{-- Saved Favorite Routes --}}
<div class="card p-3 mb-4">
    <h6 class="fw-bold mb-3"><i class="bi bi-list-ul text-primary me-1"></i>Saved Routes</h6>
    @if($routes->isEmpty())
        <p class="text-muted small mb-0">No favorite routes saved yet. Add your daily commute route above.</p>
    @else
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr>
                        <th>Label</th>
                        <th>Route</th>
                        <th>Time</th>
                        <th>Prefs</th>
                        <th>Quick Search &amp; Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($routes as $route)
                    <tr>
                        <td class="fw-semibold">{{ $route->label }}</td>
                        <td>{{ $route->pickup_point }} &rarr; {{ $route->destination }}</td>
                        <td>{{ $route->preferred_time ? substr($route->preferred_time, 0, 5) : 'Flexible' }}</td>
                        <td>
                            <span class="badge bg-secondary">{{ ucfirst($route->preferred_gender) }}</span>
                            <span class="badge bg-info text-dark">{{ $route->default_seats }} seat(s)</span>
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1 align-items-center">
                                <form action="{{ route('favorite-routes.quick-search', $route->id) }}" method="GET" class="d-flex gap-1">
                                    <input type="date" name="date" value="{{ $defaultDate }}" class="form-control form-control-sm" style="width: 135px;">
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="bi bi-search me-1"></i>Quick Search
                                    </button>
                                </form>
                                <a href="{{ route('favorite-routes.edit', $route->id) }}" class="btn btn-outline-warning btn-sm">Edit</a>
                                <form action="{{ route('favorite-routes.destroy', $route->id) }}" method="POST" onsubmit="return confirm('Delete this favorite route?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- Quick Booking History --}}
<div class="card p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0"><i class="bi bi-ticket-perforated-fill text-success me-1"></i>Recent Quick Bookings</h6>
        <span class="badge bg-success">{{ $bookings->count() }} Total</span>
    </div>
    @if($bookings->isEmpty())
        <p class="text-muted small mb-0">No quick bookings yet. Run a Quick Search on any favorite route to reserve seats.</p>
    @else
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Ride</th>
                        <th>Pickup Stop</th>
                        <th>Seats</th>
                        <th>Total Fare</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                    <tr>
                        <td>#{{ $booking->id }}</td>
                        <td>
                            @if($booking->ride)
                                {{ $booking->ride->pickup_point }} &rarr; {{ $booking->ride->destination }}
                                <br><small class="text-muted">{{ $booking->ride->departure_time->format('d M Y, h:i A') }}</small>
                            @else
                                Ride #{{ $booking->ride_id }}
                            @endif
                        </td>
                        <td>{{ $booking->pickup_stop }}</td>
                        <td>{{ $booking->seats_booked }}</td>
                        <td class="fw-bold text-success">৳{{ number_format($booking->total_fare, 2) }}</td>
                        <td><span class="badge bg-success">{{ ucfirst($booking->status) }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
