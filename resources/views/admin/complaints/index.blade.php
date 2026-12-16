@extends('layouts.app')
@section('title', 'Complaint & Admin Action Management — Bracu Ride Share')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-0"><i class="bi bi-gavel text-danger me-2"></i>Complaint &amp; Admin Action Management</h3>
        <small class="text-muted">Review reported drivers/riders, warn/suspend/remove accounts, and audit every timestamped administrative action.</small>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Admin Dashboard</a>
</div>

{{-- Summary Stats --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3 text-center border-warning">
            <div class="small text-muted">Pending Complaints</div>
            <div class="fs-3 fw-bold text-warning">{{ $stats['pending_complaints'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 text-center">
            <div class="small text-muted">Resolved Reports</div>
            <div class="fs-3 fw-bold text-success">{{ $stats['resolved_complaints'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 text-center">
            <div class="small text-muted">Moderated Accounts</div>
            <div class="fs-3 fw-bold text-danger">{{ $stats['moderated_accounts'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 text-center">
            <div class="small text-muted">Logged Admin Actions</div>
            <div class="fs-3 fw-bold text-primary">{{ $stats['total_actions_logged'] }}</div>
        </div>
    </div>
</div>

{{-- Complaints Queue --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="bi bi-flag-fill text-danger me-2"></i>User Reports Queue ({{ $complaints->count() }})</span>
        <div class="btn-group btn-group-sm">
            @foreach(['all' => 'All', 'pending' => 'Pending', 'resolved' => 'Resolved', 'dismissed' => 'Dismissed'] as $key => $label)
                <a href="{{ route('admin.complaints.index', ['status' => $key]) }}"
                   class="btn {{ $statusFilter === $key ? 'btn-primary' : 'btn-outline-secondary' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>
    <div class="card-body">
        @forelse($complaints as $complaint)
            @php
                $target = $complaint->reportedUser;
                $statusBadge = match ($complaint->status) {
                    'resolved' => 'bg-success',
                    'dismissed' => 'bg-secondary',
                    default => 'bg-warning text-dark',
                };
                $accountBadge = match ($target?->account_status) {
                    'warned' => 'bg-warning text-dark',
                    'suspended' => 'bg-danger',
                    'removed' => 'bg-dark',
                    default => 'bg-success',
                };
            @endphp
            <div class="border rounded p-3 mb-3 {{ $complaint->status === 'pending' ? 'bg-light border-warning' : '' }}">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                    <div>
                        <span class="badge bg-dark me-1">Report #{{ $complaint->id }}</span>
                        <span class="badge {{ $statusBadge }} text-uppercase me-1">{{ $complaint->status }}</span>
                        <strong class="text-danger">{{ $complaint->reason }}</strong>
                        <div class="small text-muted mt-1">
                            Filed by <strong>{{ $complaint->reporter?->name }}</strong> ({{ $complaint->reporter?->student_id }}, {{ ucfirst($complaint->reporter?->role ?? '') }})
                            on {{ $complaint->created_at->format('d M Y, h:i A') }}
                            @if($complaint->booking)
                                • Linked to Booking #{{ $complaint->booking->id }} ({{ $complaint->booking->ride->originPoint->name }} &rarr; {{ $complaint->booking->ride->destinationPoint->name }})
                            @endif
                        </div>
                    </div>
                    @if($target)
                        <div class="text-end small">
                            <div>Reported: <strong>{{ $target->name }}</strong> (<code>{{ $target->student_id }}</code> • {{ ucfirst($target->role) }})</div>
                            <span class="badge {{ $accountBadge }} text-uppercase">{{ $target->account_status }}</span>
                            <span class="badge bg-light text-dark border">Warnings: {{ $target->warning_count }}</span>
                        </div>
                    @endif
                </div>

                <div class="p-2 bg-white border rounded small mb-3">
                    {{ $complaint->description }}
                </div>

                @if($complaint->status === 'pending' && $target)
                    <form method="POST" action="{{ route('admin.complaints.action', $complaint) }}" class="row g-2 align-items-end">
                        @csrf
                        <div class="col-md-3">
                            <label class="form-label small mb-1 fw-semibold">Admin Decision</label>
                            <select name="action" class="form-select form-select-sm complaint-action-select" required>
                                <option value="warn">Warn Account</option>
                                <option value="suspend">Suspend Account</option>
                                <option value="remove">Remove Account</option>
                                <option value="dismiss">Dismiss Report</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small mb-1">Suspend Days</label>
                            <input type="number" name="suspend_days" min="1" max="365" value="7" class="form-control form-control-sm" placeholder="7">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small mb-1 fw-semibold">Reason / Outcome Notes (Sent to Users &amp; Logged)</label>
                            <input type="text" name="resolution_notes" class="form-control form-control-sm" required minlength="5"
                                   placeholder="Explain the review finding and action taken...">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-danger btn-sm w-100">Execute &amp; Log</button>
                        </div>
                    </form>
                @elseif($complaint->reviewed_at)
                    <div class="small text-muted">
                        <i class="bi bi-check-circle-fill text-success me-1"></i>
                        Action: <strong class="text-uppercase">{{ $complaint->resolution_action }}</strong>
                        by <strong>{{ $complaint->reviewer?->name ?? 'Admin' }}</strong>
                        at {{ $complaint->reviewed_at->format('d M Y, h:i A') }}
                        — <em>{{ $complaint->resolution_notes }}</em>
                    </div>
                @endif
            </div>
        @empty
            <div class="text-center text-muted small py-4">No complaints matching this filter.</div>
        @endforelse
    </div>
</div>

{{-- Moderated Accounts (Reinstate option) --}}
@if($moderatedUsers->isNotEmpty())
<div class="card mb-4">
    <div class="card-header"><i class="bi bi-person-slash text-danger me-2"></i>Warned, Suspended &amp; Removed Accounts</div>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>User</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Warnings</th>
                    <th>Reason / Expiry</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($moderatedUsers as $mUser)
                    <tr>
                        <td><strong>{{ $mUser->name }}</strong> (<code>{{ $mUser->student_id }}</code>)</td>
                        <td class="text-capitalize">{{ $mUser->role }}</td>
                        <td><span class="badge bg-dark text-uppercase">{{ $mUser->account_status }}</span></td>
                        <td>{{ $mUser->warning_count }}</td>
                        <td>
                            {{ $mUser->status_reason ?? '—' }}
                            @if($mUser->suspended_until)
                                <div class="text-muted">Until {{ $mUser->suspended_until->format('d M Y, h:i A') }}</div>
                            @endif
                        </td>
                        <td>
                            @if(in_array($mUser->account_status, ['suspended', 'warned'], true))
                                <form method="POST" action="{{ route('admin.users.reinstate', $mUser) }}" class="d-flex gap-1">
                                    @csrf
                                    <input type="text" name="reason" class="form-control form-control-sm" placeholder="Reinstate note..." required style="width: 150px;">
                                    <button class="btn btn-outline-success btn-sm">Reinstate</button>
                                </form>
                            @else
                                <span class="text-muted">Permanently removed</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- Immutable Admin Action Audit Log --}}
<div class="card">
    <div class="card-header"><i class="bi bi-clipboard2-check-fill text-primary me-2"></i>Administrative Action Audit Log (Timestamped)</div>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Timestamp</th>
                    <th>Responsible Admin</th>
                    <th>Action</th>
                    <th>Affected User</th>
                    <th>Complaint</th>
                    <th>Reason / Notes</th>
                </tr>
            </thead>
            <tbody>
                @forelse($actionLogs as $log)
                    @php
                        $actBadge = match ($log->action) {
                            'warn' => 'bg-warning text-dark',
                            'suspend', 'reject_driver' => 'bg-danger',
                            'remove' => 'bg-dark',
                            'approve_driver', 'reinstate' => 'bg-success',
                            default => 'bg-secondary',
                        };
                    @endphp
                    <tr>
                        <td class="text-nowrap">{{ $log->acted_at->format('d M Y, h:i:s A') }}</td>
                        <td><strong>{{ $log->admin?->name ?? 'Admin' }}</strong></td>
                        <td><span class="badge {{ $actBadge }} text-uppercase">{{ str_replace('_', ' ', $log->action) }}</span></td>
                        <td>{{ $log->target_user_name }} @if($log->target_user_student_id) (<code>{{ $log->target_user_student_id }}</code>) @endif</td>
                        <td>{{ $log->complaint_id ? '#' . $log->complaint_id : '—' }}</td>
                        <td>{{ $log->reason }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No administrative actions logged yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
