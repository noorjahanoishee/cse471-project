@extends('layouts.app')
@section('title', 'Trust Score & Loyalty — Bracu Ride Share')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Trust Score, Verified Badge & Loyalty</h3>
        <p class="text-muted small mb-0">Calculated automatically from rating, completed trips, cancellation rate, and complaints.</p>
    </div>
    <form method="POST" action="{{ route('trust.refresh') }}">
        @csrf
        <button class="btn btn-outline-primary btn-sm"><i class="bi bi-arrow-clockwise me-1"></i>Recalculate Score</button>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card p-3 h-100">
            <div class="small text-muted">Current Trust Score</div>
            <div class="d-flex align-items-baseline gap-2 mt-1">
                <span class="fs-2 fw-bold">{{ number_format($user->trust_score, 1) }}</span>
                <span class="text-muted">/ 100</span>
            </div>
            <div class="mt-2">
                @if($user->isTrustedVerified())
                    <span class="badge bg-success"><i class="bi bi-patch-check-fill me-1"></i>Verified Trusted Driver</span>
                @elseif($user->isTrustRestricted())
                    <span class="badge bg-danger"><i class="bi bi-slash-circle me-1"></i>Restricted</span>
                @elseif($user->isTrustWarned())
                    <span class="badge bg-warning text-dark"><i class="bi bi-exclamation-triangle-fill me-1"></i>Warning</span>
                @else
                    <span class="badge bg-primary">Good Standing</span>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 h-100">
            <div class="small text-muted">Verified Badge Eligibility</div>
            @if($user->isDriver())
                @if($user->isTrustedVerified())
                    <div class="fw-semibold text-success mt-1"><i class="bi bi-patch-check-fill me-1"></i>Badge Active</div>
                    <div class="small text-muted mt-1">Your rides receive priority placement in search results.</div>
                @else
                    <div class="fw-semibold text-secondary mt-1">Not Yet Earned</div>
                    <div class="small text-muted mt-1">
                        Requires: Approved driver, Trust Score &ge; {{ config('trust.thresholds.verified_badge_min_score') }},
                        &ge; {{ config('trust.thresholds.verified_badge_min_completed_trips') }} completed trips,
                        and &le; {{ config('trust.thresholds.verified_badge_max_complaints') }} complaints.
                    </div>
                @endif
            @elseif($user->isAdmin())
                <div class="fw-semibold mt-1">Administrator Account</div>
                <div class="small text-muted mt-1">Administrator accounts oversee driver verification and trust monitoring; verified badges apply to approved drivers.</div>
            @else
                <div class="fw-semibold mt-1">Rider Account</div>
                <div class="small text-muted mt-1">Verified badges apply to approved drivers; your trust score unlocks loyal-client rewards.</div>
            @endif
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 h-100">
            <div class="small text-muted">Loyalty Cashback Balance</div>
            <div class="fs-2 fw-bold text-success mt-1">৳{{ number_format($user->loyalty_cashback_balance, 2) }}</div>
            <div class="small mt-1">
                @if($isLoyal)
                    <span class="badge bg-success-subtle text-success border border-success-subtle">Loyal Client Active</span>
                    <span class="text-muted ms-1">Preference: {{ ucfirst($user->loyalty_preference) }}</span>
                @else
                    <span class="text-muted">Complete {{ config('trust.loyalty.min_completed_trips') }}+ trips with score &ge; {{ config('trust.loyalty.min_trust_score') }} to unlock {{ config('trust.loyalty.discount_rate') * 100 }}% discount or cashback.</span>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card p-4 h-100">
            <h5 class="fw-bold text-primary mb-3"><i class="bi bi-speedometer2 me-2"></i>Trust Score Breakdown</h5>
            <ul class="list-group list-group-flush small">
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span>
                        Average Rating ({{ $breakdown['metrics']['ratings_count'] > 0 ? number_format($breakdown['effective_rating'], 2) . ' / 5.0' : 'Neutral baseline ' . number_format($breakdown['effective_rating'], 1) . ' — awaiting M3-2 ratings' }})
                    </span>
                    <strong class="text-success">+{{ number_format($breakdown['rating_points'], 2) }} / {{ config('trust.weights.rating_max') }}</strong>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span>Completed Trips ({{ $breakdown['metrics']['completed_trips'] }})</span>
                    <strong class="text-success">+{{ number_format($breakdown['trip_points'], 2) }} / {{ config('trust.weights.completed_trips_base') + config('trust.weights.completed_trips_bonus_cap') }}</strong>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span>Cancellation Rate ({{ number_format($breakdown['metrics']['cancellation_rate'], 1) }}% across {{ $breakdown['metrics']['decided_trips'] }} decided trips)</span>
                    <strong class="text-success">+{{ number_format($breakdown['reliability_points'], 2) }} / {{ config('trust.weights.cancellation_max') }}</strong>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span>Complaints ({{ $breakdown['metrics']['complaints_count'] }} — integrated with M3-5)</span>
                    <strong class="{{ $breakdown['complaint_penalty'] > 0 ? 'text-danger' : 'text-muted' }}">-{{ number_format($breakdown['complaint_penalty'], 2) }}</strong>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0 fw-bold">
                    <span>Total Trust Score</span>
                    <span>{{ number_format($breakdown['score'], 2) }} / 100</span>
                </li>
            </ul>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card p-4 h-100">
            <h5 class="fw-bold text-primary mb-3"><i class="bi bi-gift me-2"></i>Loyal Client Cashback / Discount Option</h5>
            <p class="small text-muted">
                Eligible riders (&ge; {{ config('trust.loyalty.min_completed_trips') }} completed trips, trust score &ge; {{ config('trust.loyalty.min_trust_score') }}, good standing) receive either an instant
                <strong>{{ config('trust.loyalty.discount_rate') * 100 }}% discount</strong> per booking or
                <strong>{{ config('trust.loyalty.cashback_rate') * 100 }}% cashback</strong> credited on ride completion.
            </p>
            <form method="POST" action="{{ route('trust.loyalty-preference') }}" class="mt-2">
                @csrf
                @method('PUT')
                <label class="form-label small fw-semibold" for="loyalty_preference">Default Loyalty Benefit</label>
                <div class="d-flex gap-2">
                    <select name="loyalty_preference" id="loyalty_preference" class="form-select form-select-sm" required>
                        <option value="cashback" @selected($user->loyalty_preference === 'cashback')>Cashback Credit ({{ config('trust.loyalty.cashback_rate') * 100 }}% added to wallet on completion)</option>
                        <option value="discount" @selected($user->loyalty_preference === 'discount')>Instant Fare Discount ({{ config('trust.loyalty.discount_rate') * 100 }}% off seat fare)</option>
                    </select>
                    <button class="btn btn-primary btn-sm text-nowrap">Save Preference</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header fw-semibold">Loyalty Cashback & Discount History</div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0 small">
                    <thead class="table-light">
                        <tr><th>Date</th><th>Type</th><th>Amount</th><th>Details</th></tr>
                    </thead>
                    <tbody>
                        @forelse($loyaltyTransactions as $tx)
                            <tr>
                                <td>{{ $tx->created_at->format('d M Y') }}</td>
                                <td><span class="badge bg-light text-dark border text-uppercase">{{ str_replace('_', ' ', $tx->type) }}</span></td>
                                <td class="fw-semibold text-success">৳{{ number_format($tx->amount, 2) }}</td>
                                <td>{{ $tx->description }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">No loyalty transactions yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header fw-semibold">Trust Score Evaluation History</div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0 small">
                    <thead class="table-light">
                        <tr><th>Date</th><th>Score</th><th>Tier</th><th>Reason</th></tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td>{{ $log->created_at->format('d M Y H:i') }}</td>
                                <td class="fw-semibold">{{ number_format($log->score, 1) }}</td>
                                <td><span class="badge bg-secondary text-uppercase">{{ $log->tier }}</span></td>
                                <td>{{ str_replace('_', ' ', $log->reason) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">No evaluation logs yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@if($user->isAdmin())
    <div class="card mt-4">
        <div class="card-header fw-semibold">Administrator Trust Score Monitor</div>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0 small">
                <thead class="table-light">
                    <tr><th>User</th><th>Role</th><th>Score</th><th>Tier</th><th>Trips / Cancel %</th><th>Complaints</th><th>Action</th></tr>
                </thead>
                <tbody>
                    @foreach($monitoredUsers as $member)
                        <tr>
                            <td>{{ $member->name }} ({{ $member->student_id }})</td>
                            <td class="text-uppercase">{{ $member->role }}</td>
                            <td class="fw-bold">{{ number_format($member->trust_score, 1) }}</td>
                            <td>
                                @if($member->isTrustedVerified())
                                    <span class="badge bg-success">Verified</span>
                                @elseif($member->isTrustRestricted())
                                    <span class="badge bg-danger">Restricted</span>
                                @elseif($member->isTrustWarned())
                                    <span class="badge bg-warning text-dark">Warned</span>
                                @else
                                    <span class="badge bg-primary">Good</span>
                                @endif
                            </td>
                            <td>{{ $member->completed_trips_count }} / {{ number_format($member->cancellation_rate, 1) }}%</td>
                            <td>{{ $member->complaints_count }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.trust.recalculate', $member) }}">
                                    @csrf
                                    <button class="btn btn-outline-primary btn-sm">Recalculate</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
