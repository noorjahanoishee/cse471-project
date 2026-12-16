@extends('layouts.app')
@section('title', 'My Bookings — Bracu Ride Share')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Current & Past Bookings</h3>
    <span class="badge bg-light text-dark border"><i class="bi bi-shield-lock-fill text-primary me-1"></i>Contact info visible only during active bookings</span>
</div>

{{-- Current / Active Bookings --}}
<div class="card mb-4">
    <div class="card-header text-primary"><i class="bi bi-clock-history me-2"></i>Current Active Bookings (Pending / Confirmed)</div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Route & Departure</th>
                    <th>{{ $user->isDriver() ? 'Rider & Contact' : 'Driver, Vehicle & Contact' }}</th>
                    <th>Distance & Non-Profit Share</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($currentBookings as $booking)
                    @php
                        $counterparty = $user->isDriver() ? $booking->rider : $booking->ride->driver;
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
                            @endif
                            <div class="small text-success mt-1">
                                <i class="bi bi-telephone-fill me-1"></i>{{ $counterparty->phone }} •
                                <i class="bi bi-envelope-fill ms-1 me-1"></i>{{ $counterparty->email }}
                            </div>
                            @if(in_array($booking->status, ['confirmed', 'completed'], true) && $user->canViewPaymentDetailsOf($counterparty) && $counterparty->paymentMethod)
                                <div class="small text-muted mt-1">Reimbursement: {{ ucfirst(str_replace('_', ' ', $counterparty->paymentMethod->method)) }}@if($counterparty->paymentMethod->wallet_identifier) · {{ $counterparty->paymentMethod->wallet_identifier }}@endif</div>
                            @endif
                        </td>
                        <td>
                            <div>{{ $booking->distance_km }} km • <strong class="text-success">৳{{ number_format($booking->netFareShare(), 2) }}</strong></div>
                            @if($booking->loyalty_discount_amount > 0)
                                <div class="small text-success">Loyalty saved ৳{{ number_format($booking->loyalty_discount_amount, 2) }} (base ৳{{ number_format($booking->calculated_fare_share, 2) }})</div>
                            @endif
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
                                @elseif($user->isDriver() && $booking->status === 'confirmed' && $booking->ride->departure_time->lte(now()))
                                    <form method="POST" action="{{ route('rides.complete', $booking->ride) }}" onsubmit="return confirm('Complete the ride and create its fare ledger?')">
                                        @csrf
                                        <button class="btn btn-primary btn-sm">Complete ride</button>
                                    </form>
                                @endif

                                @if(!$user->isDriver() && $booking->ride->departure_time->gt(now()->addMinutes(config('rides.cancellation_cutoff_minutes', 120))))
                                    <form method="POST" action="{{ route('bookings.status', $booking) }}" onsubmit="return confirm('Cancel this booking?')">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="cancelled">
                                        <button class="btn btn-outline-secondary btn-sm">Cancel</button>
                                    </form>
                                @endif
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
                    <th>Route & Date</th>
                    <th>{{ $user->isDriver() ? 'Rider' : 'Driver' }}</th>
                    <th>Contact Visibility</th>
                    <th>Distance & Fare Share</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pastBookings as $booking)
                    @php
                        $counterparty = $user->isDriver() ? $booking->rider : $booking->ride->driver;
                        $canSee = $user->canViewContactOf($counterparty);
                    @endphp
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $booking->ride->originPoint->name }} → {{ $booking->ride->destinationPoint->name }}</div>
                            <div class="small text-muted">{{ $booking->ride->departure_time->format('d M Y, h:i A') }}</div>
                        </td>
                        <td>
                            {{ $counterparty->name }}
                            @if($booking->status === 'completed' && $user->canViewPaymentDetailsOf($counterparty) && $counterparty->paymentMethod)
                                <div class="small text-muted">Reimbursement: {{ ucfirst(str_replace('_', ' ', $counterparty->paymentMethod->method)) }}@if($counterparty->paymentMethod->wallet_identifier) · {{ $counterparty->paymentMethod->wallet_identifier }}@endif</div>
                            @endif
                        </td>
                        <td>
                            @if($canSee)
                                <span class="small text-muted">{{ $counterparty->phone }} (Active on another ride)</span>
                            @else
                                <span class="privacy-masked"><i class="bi bi-eye-slash-fill me-1"></i>Hidden (No active booking)</span>
                            @endif
                        </td>
                        <td>{{ $booking->distance_km }} km • ৳{{ number_format($booking->calculated_fare_share, 2) }}</td>
                        <td><span class="badge bg-secondary text-uppercase">{{ $booking->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No past bookings found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
