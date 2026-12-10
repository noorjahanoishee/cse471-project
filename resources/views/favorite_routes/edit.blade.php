@extends('layouts.app')
@section('title', 'Edit Favorite Route — Bracu Ride Share')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="mb-3">
            <a href="{{ route('favorite-routes.index') }}" class="text-decoration-none small">
                <i class="bi bi-arrow-left me-1"></i>Back to Favorite Routes
            </a>
        </div>

        <div class="card p-4">
            <h4 class="fw-bold mb-1"><i class="bi bi-pencil-square text-warning me-2"></i>Edit Favorite Route</h4>
            <p class="text-muted small mb-4">Update your saved commute preferences</p>

            <form action="{{ route('favorite-routes.update', $route->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label small">Route Label</label>
                    <input type="text" name="label" class="form-control @error('label') is-invalid @enderror"
                           value="{{ old('label', $route->label) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small">Pickup Point</label>
                    <input type="text" name="pickup_point" class="form-control @error('pickup_point') is-invalid @enderror"
                           value="{{ old('pickup_point', $route->pickup_point) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small">Destination</label>
                    <input type="text" name="destination" class="form-control @error('destination') is-invalid @enderror"
                           value="{{ old('destination', $route->destination) }}" required>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label small">Preferred Time</label>
                        <input type="time" name="preferred_time" class="form-control"
                               value="{{ old('preferred_time', $route->preferred_time ? substr($route->preferred_time, 0, 5) : '') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Gender Preference</label>
                        <select name="preferred_gender" class="form-select">
                            <option value="any" @selected(old('preferred_gender', $route->preferred_gender) === 'any')>Any</option>
                            <option value="male" @selected(old('preferred_gender', $route->preferred_gender) === 'male')>Male</option>
                            <option value="female" @selected(old('preferred_gender', $route->preferred_gender) === 'female')>Female</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Default Seats</label>
                        <input type="number" name="default_seats" min="1" max="6" class="form-control"
                               value="{{ old('default_seats', $route->default_seats) }}">
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-save me-1"></i>Save Changes
                    </button>
                    <a href="{{ route('favorite-routes.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
