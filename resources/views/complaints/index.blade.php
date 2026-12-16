@extends('layouts.app')
@section('title', 'Report a User & My Complaints — Bracu Ride Share')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-0"><i class="bi bi-flag-fill text-danger me-2"></i>Report a Driver or Rider</h3>
        <small class="text-muted">Submit a report with a reason and description. Administrators review every case and notify you of the outcome.</small>
    </div>
    <a href="{{ route('safety.index') }}" class="btn btn-outline-success btn-sm"><i class="bi bi-shield-check me-1"></i>Safety Center</a>
</div>

@if($user->isWarned())
    <div class="alert alert-warning mb-4">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Account Warning Notice:</strong> You currently have <strong>{{ $user->warning_count }}</strong> official warning(s) on your account.
        @if($user->status_reason)
            Latest reason: <em>{{ $user->status_reason }}</em>
        @endif
    </div>
@endif

<div class="row g-4">
    {{-- Submit Complaint Form --}}
    <div class="col-lg-5">
        <div class="card p-4">
            <h5 class="fw-bold text-danger mb-1"><i class="bi bi-exclamation-octagon me-2"></i>Submit a New Report</h5>
            <p class="small text-muted mb-3">False or abusive reports may result in administrative action.</p>

            <form method="POST" action="{{ route('complaints.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Driver or Rider to Report</label>
                    <select name="reported_user_id" class="form-select form-select-sm" required>
                        <option value="">-- Select Student / Driver --</option>
                        @foreach($reportableUsers as $target)
                            <option value="{{ $target->id }}" @selected(old('reported_user_id', $preselectedUserId) == $target->id)>
                                {{ $target->name }} ({{ $target->student_id }}) — {{ ucfirst($target->role) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Related Booking (Optional)</label>
                    <select name="booking_id" class="form-select form-select-sm">
                        <option value="">-- Not tied to a specific booking --</option>
                        @foreach($userBookings as $b)
                            <option value="{{ $b->id }}" @selected(old('booking_id', $preselectedBookingId) == $b->id)>
                                Booking #{{ $b->id }}: {{ $b->ride->originPoint->name }} &rarr; {{ $b->ride->destinationPoint->name }} ({{ $b->ride->departure_time->format('d M Y') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Reason</label>
                    <select name="reason" class="form-select form-select-sm" required>
                        <option value="">-- Select Reason --</option>
                        @foreach($reasons as $reason)
                            <option value="{{ $reason }}" @selected(old('reason') === $reason)>{{ $reason }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Detailed Description</label>
                    <textarea name="description" rows="4" class="form-control form-control-sm" required minlength="10"
                              placeholder="Describe what happened, including date, pickup point, and any relevant details...">{{ old('description') }}</textarea>
                </div>

                <button type="submit" class="btn btn-danger btn-sm w-100"><i class="bi bi-send-exclamation me-1"></i>Submit Report to Admin</button>
            </form>
        </div>
    </div>

    {{-- My Submitted Complaints & Account Notices --}}
    <div class="col-lg-7">
        <div class="card p-4 mb-4">
            <h5 class="fw-bold text-primary mb-3"><i class="bi bi-journal-text me-2"></i>My Submitted Reports ({{ $submittedComplaints->count() }})</h5>
            @forelse($submittedComplaints as $complaint)
                @php
                    $statusBadge = match ($complaint->status) {
                        'resolved' => 'bg-success',
                        'dismissed' => 'bg-secondary',
                        default => 'bg-warning text-dark',
                    };
                @endphp
                <div class="border rounded p-3 mb-3 bg-light">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <div>
                            <strong>Report #{{ $complaint->id }}</strong> against
                            <strong>{{ $complaint->reportedUser?->name ?? 'User' }}</strong>
                            <span class="badge bg-white text-dark border ms-1">{{ $complaint->reason }}</span>
                        </div>
                        <span class="badge {{ $statusBadge }} text-uppercase">{{ $complaint->status }}</span>
                    </div>
                    <p class="small mb-2">{{ $complaint->description }}</p>
                    <div class="small text-muted">
                        Submitted {{ $complaint->created_at->format('d M Y, h:i A') }}
                        @if($complaint->booking)
                            • Booking #{{ $complaint->booking->id }}
                        @endif
                    </div>

                    @if($complaint->reviewed_at)
                        <div class="alert alert-light border mt-2 mb-0 py-2 small">
                            <strong>Admin Outcome:</strong>
                            <span class="badge bg-dark text-uppercase ms-1">{{ $complaint->resolution_action }}</span>
                            <span class="text-muted ms-1">({{ $complaint->reviewed_at->format('d M Y, h:i A') }})</span>
                            <div class="mt-1">{{ $complaint->resolution_notes }}</div>
                        </div>
                    @endif
                </div>
            @empty
                <div class="alert alert-light border text-center small text-muted mb-0">
                    You have not submitted any complaints.
                </div>
            @endforelse
        </div>

        @if($accountActions->isNotEmpty())
            <div class="card p-4">
                <h6 class="fw-bold text-warning mb-3"><i class="bi bi-shield-exclamation me-1"></i>Administrative Notices on Your Account</h6>
                @foreach($accountActions as $log)
                    <div class="border rounded p-2 mb-2 small bg-light">
                        <div class="d-flex justify-content-between">
                            <span class="badge bg-dark text-uppercase">{{ str_replace('_', ' ', $log->action) }}</span>
                            <span class="text-muted">{{ $log->acted_at->format('d M Y, h:i A') }}</span>
                        </div>
                        <div class="mt-1">{{ $log->reason }}</div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
