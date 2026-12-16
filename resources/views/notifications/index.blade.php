@extends('layouts.app')
@section('title', 'Notification Center — Bracu Ride Share')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-0"><i class="bi bi-bell-fill text-primary me-2"></i>In-System Notifications</h3>
        <small class="text-muted">Live disappearing notifications for requests, acceptances, declines, cancellations, ride changes, and departure reminders.</small>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <form method="POST" action="{{ route('notifications.reminders.check') }}">
            @csrf
            <button class="btn btn-outline-primary btn-sm"><i class="bi bi-alarm me-1"></i>Check Departure Reminders</button>
        </form>
        @if($unreadCount > 0)
            <form method="POST" action="{{ route('notifications.read') }}">
                @csrf
                <button class="btn btn-primary btn-sm"><i class="bi bi-check2-all me-1"></i>Mark All Read ({{ $unreadCount }})</button>
            </form>
        @endif
    </div>
</div>

{{-- Category Filter Pills --}}
<div class="card p-3 mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex flex-wrap gap-1">
            <a href="{{ route('notifications.index') }}" class="btn btn-sm {{ !$category ? 'btn-primary' : 'btn-outline-secondary' }}">All Active</a>
            @foreach($categories as $key => $label)
                <a href="{{ route('notifications.index', ['category' => $key, 'show_expired' => $showExpired ? 1 : null]) }}"
                   class="btn btn-sm {{ $category === $key ? 'btn-primary' : 'btn-outline-secondary' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
        <a href="{{ route('notifications.index', ['category' => $category, 'show_expired' => $showExpired ? null : 1]) }}" class="small text-decoration-none">
            {{ $showExpired ? 'Hide Expired Notifications' : 'Show Expired History' }}
        </a>
    </div>
</div>

{{-- Notifications Feed --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-inbox-fill me-2 text-primary"></i>Notifications ({{ $notifications->count() }})</span>
        <span class="small text-muted">Disappearing alerts auto-dismiss after their countdown &amp; auto-expire when stale</span>
    </div>
    <div class="list-group list-group-flush">
        @forelse($notifications as $n)
            @php
                $badgeClass = match ($n->type) {
                    'success' => 'bg-success',
                    'warning' => 'bg-warning text-dark',
                    'danger' => 'bg-danger',
                    default => 'bg-primary',
                };
                $isExpired = $n->expires_at && $n->expires_at->isPast();
            @endphp
            <div class="list-group-item p-3 {{ $n->is_read ? '' : 'bg-light' }}">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                            <span class="badge {{ $badgeClass }}">{{ $n->category_label }}</span>
                            @if(!$n->is_read)
                                <span class="badge bg-danger">Unread</span>
                            @endif
                            @if($n->is_disappearing)
                                <span class="badge bg-light text-dark border"><i class="bi bi-hourglass-split me-1"></i>Disappearing ({{ $n->auto_dismiss_seconds }}s)</span>
                            @endif
                            @if($isExpired)
                                <span class="badge bg-secondary">Expired</span>
                            @endif
                            <strong class="ms-1">{{ $n->title }}</strong>
                        </div>
                        <p class="mb-1 small">{{ $n->message }}</p>
                        <div class="small text-muted">
                            <i class="bi bi-clock me-1"></i>{{ $n->created_at->format('d M Y, h:i A') }} ({{ $n->created_at->diffForHumans() }})
                            @if($n->expires_at && !$isExpired)
                                • Auto-expires {{ $n->expires_at->diffForHumans() }}
                            @endif
                        </div>
                    </div>
                    <div class="d-flex gap-1">
                        @if(!$n->is_read)
                            <form method="POST" action="{{ route('notifications.mark-read', $n) }}">
                                @csrf
                                <button class="btn btn-outline-success btn-sm">Mark Read</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="p-4 text-center text-muted small">
                <i class="bi bi-bell-slash fs-4 d-block mb-2"></i>
                No notifications in this view.
            </div>
        @endforelse
    </div>
</div>
@endsection
