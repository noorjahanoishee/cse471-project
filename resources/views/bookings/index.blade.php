@extends('layouts.app')
@section('title', 'My Bookings — Bracu Ride Share')

@section('content')
<<<<<<< HEAD
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Current & Past Bookings</h3>
    <span class="badge bg-light text-dark border"><i class="bi bi-shield-lock-fill text-primary me-1"></i>Contact info visible only during active bookings</span>
=======
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-0">Current &amp; Past Bookings</h3>
        <small class="text-muted">Trusted Buddy &amp; Carpool Squad requests are prioritized at the top.</small>
    </div>
    <div class="d-flex gap-2 align-items-center flex-wrap">
        <span class="badge bg-light text-dark border"><i class="bi bi-shield-lock-fill text-primary me-1"></i>Contact info visible only during active bookings</span>
        <a href="{{ route('safety.index') }}" class="btn btn-outline-success btn-sm"><i class="bi bi-shield-check me-1"></i>Safety Center</a>
    </div>
>>>>>>> origin/main
</div>

{{-- Current / Active Bookings --}}
<div class="card mb-4">
    <div class="card-header text-primary"><i class="bi bi-clock-history me-2"></i>Current Active Bookings (Pending / Confirmed)</div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
<<<<<<< HEAD
                    <th>Route & Departure</th>
                    <th>{{ $user->isDriver() ? 'Rider & Contact' : 'Driver, Vehicle & Contact' }}</th>
                    <th>Distance & Non-Profit Share</th>
                    <th>Status</th>
                    <th>Actions</th>
=======
                    <th>Route &amp; Departure</th>
                    <th>{{ $user->isDriver() ? 'Rider & Contact' : 'Driver, Vehicle & Contact' }}</th>
                    <th>Distance &amp; Non-Profit Share</th>
                    <th>Status</th>
                    <th>Actions &amp; Safety</th>
>>>>>>> origin/main
                </tr>
            </thead>
            <tbody>
                @forelse($currentBookings as $booking)
                    @php
                        $counterparty = $user->isDriver() ? $booking->rider : $booking->ride->driver;
<<<<<<< HEAD
                    @endphp
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $booking->ride->originPoint->name }} → {{ $booking->ride->destinationPoint->name }}</div>
                            <div class="small text-muted">{{ $booking->ride->departure_time->format('d M Y, h:i A') }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $counterparty->name }} ({{ $counterparty->student_id }})</div>
                            @if(!$user->isDriver())
                                <div class="small text-muted">{{ $booking->ride->vehicle_summary }}</div>
=======
                        $isTrustedPeer = in_array($counterparty->id, $trustedPeerIds ?? [], true);
                    @endphp
                    <tr class="{{ $isTrustedPeer ? 'table-primary' : '' }}">
                        <td>
                            <div class="fw-semibold">{{ $booking->ride->originPoint->name }} → {{ $booking->ride->destinationPoint->name }}</div>
                            <div class="small text-muted">{{ $booking->ride->departure_time->format('d M Y, h:i A') }}</div>
                            @if($isTrustedPeer)
                                <span class="badge bg-primary mt-1"><i class="bi bi-star-fill me-1"></i>Trusted Buddy / Squad Priority</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">
                                {{ $counterparty->name }} ({{ $counterparty->student_id }})
                                @if(!$user->isDriver() && $booking->ride->driver_verified)
                                    <span class="badge bg-success ms-1"><i class="bi bi-patch-check-fill me-1"></i>Verified</span>
                                @endif
                            </div>
                            @if(!$user->isDriver())
                                <div class="small text-muted">
                                    Plate: <code>{{ $booking->ride->vehicle_plate }}</code> • {{ $booking->ride->vehicle_summary }}
                                </div>
>>>>>>> origin/main
                            @endif
                            <div class="small text-success mt-1">
                                <i class="bi bi-telephone-fill me-1"></i>{{ $counterparty->phone }} •
                                <i class="bi bi-envelope-fill ms-1 me-1"></i>{{ $counterparty->email }}
                            </div>
                        </td>
                        <td>
                            <div>{{ $booking->distance_km }} km • <strong class="text-success">৳{{ number_format($booking->calculated_fare_share, 2) }}</strong></div>
                            <div class="small text-muted">Total Ride: ৳{{ number_format($booking->ride->total_non_profit_cost, 2) }}</div>
                        </td>
                        <td>
                            <span class="badge {{ $booking->status === 'confirmed' ? 'bg-success' : 'bg-warning text-dark' }} text-uppercase">
                                {{ $booking->status }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                @if($user->isDriver() && $booking->status === 'pending')
                                    <form method="POST" action="{{ route('bookings.status', $booking) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="confirmed">
                                        <button class="btn btn-success btn-sm">Accept</button>
                                    </form>
                                    <form method="POST" action="{{ route('bookings.status', $booking) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="declined">
                                        <button class="btn btn-outline-danger btn-sm">Decline</button>
                                    </form>
                                @elseif($user->isDriver() && $booking->status === 'confirmed')
                                    <form method="POST" action="{{ route('bookings.status', $booking) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="completed">
                                        <button class="btn btn-primary btn-sm">Mark Completed</button>
                                    </form>
                                @endif

                                <form method="POST" action="{{ route('bookings.status', $booking) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="cancelled">
                                    <button class="btn btn-outline-secondary btn-sm">Cancel</button>
                                </form>
<<<<<<< HEAD
=======

                                <form method="POST" action="{{ route('safety.bookings.share', $booking) }}">
                                    @csrf
                                    <button class="btn btn-outline-success btn-sm" title="Share driver, plate & route with emergency contact">
                                        <i class="bi bi-share-fill"></i> Share
                                    </button>
                                </form>

                                <a href="{{ route('complaints.index', ['reported_user_id' => $counterparty->id, 'booking_id' => $booking->id]) }}"
                                   class="btn btn-outline-danger btn-sm" title="Report User">
                                    <i class="bi bi-flag"></i>
                                </a>
>>>>>>> origin/main
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No active bookings right now.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Past Bookings (Contact Privacy Enforced) --}}
<div class="card">
    <div class="card-header text-secondary"><i class="bi bi-archive me-2"></i>Past Bookings (Completed / Cancelled / Declined)</div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
<<<<<<< HEAD
                    <th>Route & Date</th>
                    <th>{{ $user->isDriver() ? 'Rider' : 'Driver' }}</th>
                    <th>Contact Visibility</th>
                    <th>Distance & Fare Share</th>
                    <th>Status</th>
                    <th>Rating & Feedback</th>
=======
                    <th>Route &amp; Date</th>
                    <th>{{ $user->isDriver() ? 'Rider' : 'Driver' }}</th>
                    <th>Contact Visibility</th>
                    <th>Distance &amp; Fare Share</th>
                    <th>Status</th>
                    <th>Report</th>
>>>>>>> origin/main
                </tr>
            </thead>
            <tbody>
                @forelse($pastBookings as $booking)
                    @php
                        $counterparty = $user->isDriver() ? $booking->rider : $booking->ride->driver;
                        $canSee = $user->canViewContactOf($counterparty);
<<<<<<< HEAD
                        $myRating = $booking->ratingBy($user);
=======
>>>>>>> origin/main
                    @endphp
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $booking->ride->originPoint->name }} → {{ $booking->ride->destinationPoint->name }}</div>
                            <div class="small text-muted">{{ $booking->ride->departure_time->format('d M Y, h:i A') }}</div>
                        </td>
<<<<<<< HEAD
                        <td>
                            <a href="{{ route('users.ratings', $counterparty) }}" class="fw-semibold text-decoration-none">
                                {{ $counterparty->name }}
                            </a>
                            @php $cpAvg = $counterparty->averageRating(); @endphp
                            @if($cpAvg > 0)
                                <div class="small text-warning">
                                    <i class="bi bi-star-fill"></i> {{ number_format($cpAvg, 2) }}
                                </div>
                            @endif
                        </td>
=======
                        <td>{{ $counterparty->name }}</td>
>>>>>>> origin/main
                        <td>
                            @if($canSee)
                                <span class="small text-muted">{{ $counterparty->phone }} (Active on another ride)</span>
                            @else
                                <span class="privacy-masked"><i class="bi bi-eye-slash-fill me-1"></i>Hidden (No active booking)</span>
                            @endif
                        </td>
                        <td>{{ $booking->distance_km }} km • ৳{{ number_format($booking->calculated_fare_share, 2) }}</td>
                        <td><span class="badge bg-secondary text-uppercase">{{ $booking->status }}</span></td>
<<<<<<< HEAD
                        <td style="min-width: 260px;">
                            @if($booking->isCompleted())
                                @if($myRating)
                                    <div class="small">
                                        <span class="text-warning fw-semibold">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="bi {{ $i <= $myRating->stars ? 'bi-star-fill' : 'bi-star' }}"></i>
                                            @endfor
                                        </span>
                                        @if($myRating->moderation_status === 'flagged')
                                            <span class="badge bg-warning text-dark ms-1">Under Fraud Review</span>
                                        @elseif($myRating->moderation_status === 'rejected')
                                            <span class="badge bg-danger ms-1">Rejected</span>
                                        @else
                                            <span class="badge bg-success ms-1">Published</span>
                                        @endif
                                        @if($myRating->comment)
                                            <div class="text-muted mt-1">"{{ $myRating->comment }}"</div>
                                        @endif
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('bookings.ratings.store', $booking) }}" class="d-flex flex-column gap-1">
                                        @csrf
                                        <div class="d-flex gap-1">
                                            <select name="stars" class="form-select form-select-sm" style="width: 110px;" required>
                                                <option value="5">5 ★ Great</option>
                                                <option value="4">4 ★ Good</option>
                                                <option value="3">3 ★ Okay</option>
                                                <option value="2">2 ★ Poor</option>
                                                <option value="1">1 ★ Bad</option>
                                            </select>
                                            <input type="text" name="comment" maxlength="500" class="form-control form-control-sm" placeholder="Short comment (optional)">
                                        </div>
                                        <button class="btn btn-outline-primary btn-sm align-self-start">Submit Rating</button>
                                    </form>
                                @endif
                            @else
                                <span class="small text-muted">Completed trips only</span>
                            @endif
=======
                        <td>
                            <a href="{{ route('complaints.index', ['reported_user_id' => $counterparty->id, 'booking_id' => $booking->id]) }}"
                               class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-flag me-1"></i>Report
                            </a>
>>>>>>> origin/main
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No past bookings found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
