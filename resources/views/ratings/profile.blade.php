@extends('layouts.app')
@section('title', $profileUser->name . ' — Rating & Profile')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">{{ $profileUser->name }}</h3>
        <div class="small text-muted">
            <span class="badge bg-primary text-uppercase me-1">{{ $profileUser->role }}</span>
            Student ID: <code>{{ $profileUser->student_id }}</code>
            @if($profileUser->home_area)
                • Home Area: {{ $profileUser->home_area }}
            @endif
        </div>
    </div>
    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-sm">Back</a>
</div>

<div class="row g-4">
    {{-- Rating Summary & Distribution --}}
    <div class="col-lg-4">
        <div class="card p-4 mb-3">
            <div class="text-muted small mb-1">Average Rating</div>
            <div class="d-flex align-items-baseline gap-2 mb-2">
                <span class="display-5 fw-bold text-dark">
                    {{ $ratingCount > 0 ? number_format($averageRating, 2) : 'N/A' }}
                </span>
                @if($ratingCount > 0)
                    <span class="text-warning fs-4"><i class="bi bi-star-fill"></i></span>
                    <span class="text-muted small">/ 5.00 ({{ $ratingCount }} {{ Str::plural('review', $ratingCount) }})</span>
                @else
                    <span class="text-muted small">No verified ratings yet</span>
                @endif
            </div>

            <div class="small text-muted mb-3">
                <i class="bi bi-check-circle-fill text-success me-1"></i>
                Completed Trips: <strong>{{ $completedTripsCount }}</strong>
            </div>

            @if($ratingCount > 0)
                <div class="border-top pt-3">
                    @foreach($starDistribution as $star => $count)
                        @php $pct = $ratingCount > 0 ? round(($count / $ratingCount) * 100) : 0; @endphp
                        <div class="d-flex align-items-center gap-2 mb-1 small">
                            <span style="width: 34px;">{{ $star }} <i class="bi bi-star-fill text-warning"></i></span>
                            <div class="progress flex-grow-1" style="height: 8px;">
                                <div class="progress-bar bg-warning" style="width: {{ $pct }}%"></div>
                            </div>
                            <span class="text-muted" style="width: 24px; text-align: right;">{{ $count }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="card p-4">
            <h6 class="fw-bold mb-2">Profile & Privacy</h6>
            @if($profileUser->isDriver() && $profileUser->vehicle)
                <div class="small mb-2">
                    <strong>Vehicle:</strong> {{ $profileUser->vehicle->summary }}<br>
                    <span class="text-muted">{{ $profileUser->vehicle->seat_capacity }} seats • {{ strtoupper($profileUser->vehicle->fuel_type) }}</span>
                </div>
            @endif

            @if($canViewContact)
                <div class="small text-success">
                    <i class="bi bi-telephone-fill me-1"></i>{{ $profileUser->phone }}<br>
                    <i class="bi bi-envelope-fill me-1"></i>{{ $profileUser->email }}
                </div>
            @else
                <div class="small text-muted">
                    <i class="bi bi-shield-lock-fill me-1"></i>Contact info hidden (visible only during active bookings).
                </div>
            @endif
        </div>
    </div>

    {{-- Verified Feedback List --}}
    <div class="col-lg-8">
        <div class="card p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-chat-square-quote me-2 text-primary"></i>Verified Trip Feedback</h5>
            @forelse($ratings as $rating)
                <div class="border-bottom pb-3 mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <div>
                            <strong>{{ $rating->rater->name ?? 'BRACU Student' }}</strong>
                            <span class="badge bg-light text-dark border text-capitalize ms-1">{{ $rating->rater_role }}</span>
                            @if($rating->ride)
                                <span class="small text-muted ms-2">
                                    {{ $rating->ride->originPoint->name ?? 'Origin' }} → {{ $rating->ride->destinationPoint->name ?? 'Destination' }}
                                </span>
                            @endif
                        </div>
                        <span class="text-warning fw-semibold">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= $rating->stars ? 'bi-star-fill' : 'bi-star' }}"></i>
                            @endfor
                        </span>
                    </div>
                    @if($rating->comment)
                        <p class="mb-1 text-dark">{{ $rating->comment }}</p>
                    @else
                        <p class="mb-1 text-muted fst-italic small">No written comment.</p>
                    @endif
                    <div class="small text-muted">{{ $rating->created_at->format('d M Y, h:i A') }}</div>
                </div>
            @empty
                <div class="text-center text-muted py-4">
                    No feedback received yet. Ratings appear here after completed trips.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
