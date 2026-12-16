<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<<<<<<< HEAD
=======
    <meta name="csrf-token" content="{{ csrf_token() }}">
>>>>>>> origin/main
    <title>@yield('title', 'Bracu Ride Share')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-bracu shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            <i class="bi bi-car-front-fill me-2"></i>Bracu Ride Share
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            @auth
<<<<<<< HEAD
=======
                @php
                    $authUser = auth()->user();
                    app(\App\Services\NotificationService::class)->dispatchDepartureRemindersForUser($authUser);
                    $notifications = $authUser->systemNotifications()->active()->take(6)->get();
                    $unreadCount = $authUser->systemNotifications()->active()->where('is_read', false)->count();
                    $disappearingToasts = $authUser->systemNotifications()->pendingToasts()->take(4)->get();
                    $pendingComplaintsNavCount = $authUser->isAdmin()
                        ? \App\Models\Complaint::where('status', 'pending')->count()
                        : 0;
                @endphp

>>>>>>> origin/main
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
<<<<<<< HEAD
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.analytics.index') }}">Analytics</a>
                        </li>
                    @endif
                    @if(!auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('rides.index') }}">Available Rides</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('ride-search.index') }}">Search Rides</a>
=======
                    @if($authUser->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.analytics.index') }}">Analytics</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.complaints.index') }}">
                                Complaints
                                @if($pendingComplaintsNavCount > 0)
                                    <span class="badge bg-danger rounded-pill ms-1">{{ $pendingComplaintsNavCount }}</span>
                                @endif
                            </a>
                        </li>
                    @endif
                    @if(!$authUser->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('rides.index') }}">Rides</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('ride-search.index') }}">Search</a>
>>>>>>> origin/main
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('ride-matching.index') }}">Smart Match</a>
                        </li>
                        <li class="nav-item">
<<<<<<< HEAD
                            <a class="nav-link" href="{{ route('favorite-routes.index') }}">Favorite Routes</a>
=======
                            <a class="nav-link" href="{{ route('favorite-routes.index') }}">Favorites</a>
>>>>>>> origin/main
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('buddies.index') }}">Squad &amp; Buddies</a>
                        </li>
                        <li class="nav-item">
<<<<<<< HEAD
                            <a class="nav-link" href="{{ route('bookings.index') }}">My Bookings</a>
                        </li>
                    @endif
                    @if(auth()->user()->isApprovedDriver())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('rides.create') }}">Post a Ride</a>
=======
                            <a class="nav-link" href="{{ route('bookings.index') }}">Bookings</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('safety.index') }}"><i class="bi bi-shield-check me-1"></i>Safety</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('complaints.index') }}">Report</a>
                        </li>
                    @endif
                    @if($authUser->isApprovedDriver())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('rides.create') }}">Post Ride</a>
>>>>>>> origin/main
                        </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('calculator.index') }}">
<<<<<<< HEAD
                            <i class="bi bi-calculator me-1"></i>Fare Estimator
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('profile.edit') }}">Profile & Vehicle</a>
                    </li>
                </ul>

                @php
                    $notifications = auth()->user()->systemNotifications()->take(5)->get();
                    $unreadCount = auth()->user()->systemNotifications()->where('is_read', false)->count();
                @endphp

                <ul class="navbar-nav align-items-center gap-2">
                    <li class="nav-item dropdown">
                        <a class="nav-link position-relative" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-bell-fill fs-5"></i>
                            @if($unreadCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
=======
                            <i class="bi bi-calculator me-1"></i>Fare
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('profile.edit') }}">Profile</a>
                    </li>
                </ul>

                <ul class="navbar-nav align-items-center gap-2">
                    <li class="nav-item dropdown">
                        <a class="nav-link position-relative" href="#" data-bs-toggle="dropdown" title="In-System Notifications">
                            <i class="bi bi-bell-fill fs-5"></i>
                            @if($unreadCount > 0)
                                <span id="navUnreadBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
>>>>>>> origin/main
                                    {{ $unreadCount }}
                                </span>
                            @endif
                        </a>
<<<<<<< HEAD
                        <div class="dropdown-menu dropdown-menu-end p-2 shadow" style="min-width: 310px;">
                            <div class="d-flex justify-content-between align-items-center px-2 pb-2 border-bottom">
                                <strong class="small">System Notifications</strong>
                                @if($unreadCount > 0)
                                    <form method="POST" action="{{ route('notifications.read') }}">
                                        @csrf
                                        <button class="btn btn-link btn-sm p-0 text-decoration-none">Mark all read</button>
                                    </form>
                                @endif
                            </div>
                            @forelse($notifications as $n)
                                <div class="p-2 border-bottom {{ $n->is_read ? 'opacity-75' : 'bg-light' }}">
                                    <div class="fw-semibold small">{{ $n->title }}</div>
                                    <div class="text-muted small">{{ $n->message }}</div>
                                </div>
                            @empty
                                <div class="p-3 text-center text-muted small">No notifications yet.</div>
                            @endforelse
                        </div>
                    </li>
                    <li class="nav-item">
                        <span class="badge bg-light text-primary text-uppercase">{{ auth()->user()->role }}</span>
=======
                        <div class="dropdown-menu dropdown-menu-end p-2 shadow" style="min-width: 340px;">
                            <div class="d-flex justify-content-between align-items-center px-2 pb-2 border-bottom">
                                <strong class="small">In-System Notifications</strong>
                                <div class="d-flex gap-2 align-items-center">
                                    @if($unreadCount > 0)
                                        <form method="POST" action="{{ route('notifications.read') }}">
                                            @csrf
                                            <button class="btn btn-link btn-sm p-0 text-decoration-none">Mark all read</button>
                                        </form>
                                    @endif
                                    <a href="{{ route('notifications.index') }}" class="small text-decoration-none">View all</a>
                                </div>
                            </div>
                            @forelse($notifications as $n)
                                <div class="p-2 border-bottom {{ $n->is_read ? 'opacity-75' : 'bg-light' }}">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fw-semibold small">{{ $n->title }}</span>
                                        <span class="badge bg-light text-dark border" style="font-size: 0.68rem;">{{ $n->category_label }}</span>
                                    </div>
                                    <div class="text-muted small">{{ $n->message }}</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">{{ $n->created_at->diffForHumans() }}</div>
                                </div>
                            @empty
                                <div class="p-3 text-center text-muted small">No active notifications right now.</div>
                            @endforelse
                            <div class="pt-2 text-center">
                                <a href="{{ route('notifications.index') }}" class="btn btn-outline-primary btn-sm w-100">Open Notification Center</a>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item">
                        <span class="badge bg-light text-primary text-uppercase">{{ $authUser->role }}</span>
>>>>>>> origin/main
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-light btn-sm">Logout</button>
                        </form>
                    </li>
                </ul>
            @else
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                </ul>
            @endauth
        </div>
    </div>
</nav>

<<<<<<< HEAD
<main class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
=======
{{-- Module 2 Feature 5: Disappearing Notification Toast Stack --}}
@auth
    <div id="disappearingToastStack" class="disappearing-toast-stack" aria-live="polite" aria-atomic="true">
        @foreach($disappearingToasts as $toast)
            @php
                $toastColor = match ($toast->type) {
                    'success' => 'text-success toast-success',
                    'warning' => 'text-warning toast-warning',
                    'danger' => 'text-danger toast-danger',
                    default => 'text-primary toast-info',
                };
            @endphp
            <div class="disappearing-toast {{ $toastColor }}"
                 data-notification-id="{{ $toast->id }}"
                 data-dismiss-url="{{ route('notifications.dismiss', $toast) }}"
                 data-duration="{{ $toast->auto_dismiss_seconds }}">
                <div class="p-3 text-dark">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <div>
                            <span class="badge bg-light text-dark border me-1" style="font-size: 0.68rem;">{{ $toast->category_label }}</span>
                            <strong class="small">{{ $toast->title }}</strong>
                        </div>
                        <button type="button" class="btn-close btn-sm toast-close-btn" aria-label="Dismiss"></button>
                    </div>
                    <div class="small text-muted">{{ $toast->message }}</div>
                    <div class="d-flex justify-content-between align-items-center mt-1" style="font-size: 0.72rem;">
                        <span class="text-muted">{{ $toast->created_at->diffForHumans() }}</span>
                        <span class="text-muted"><i class="bi bi-hourglass-split me-1"></i>Disappears in <span class="toast-seconds">{{ $toast->auto_dismiss_seconds }}</span>s</span>
                    </div>
                </div>
                <div class="disappearing-toast-progress">
                    <div class="disappearing-toast-bar"></div>
                </div>
            </div>
        @endforeach
    </div>
@endauth

<main class="container pb-5">
    @auth
        @if(auth()->user()->isWarned())
            <div class="alert alert-warning d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Account Warning ({{ auth()->user()->warning_count }}):</strong>
                    {{ auth()->user()->status_reason ?? 'An administrator issued a formal warning on your account. Please adhere to BRACU Ride Share community guidelines.' }}
                </div>
                <a href="{{ route('complaints.index') }}" class="btn btn-sm btn-outline-dark">View Notices</a>
            </div>
        @endif
    @endauth

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show auto-disappear-alert" data-auto-dismiss="6">
>>>>>>> origin/main
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
<<<<<<< HEAD
        <div class="alert alert-danger alert-dismissible fade show">
=======
        <div class="alert alert-danger alert-dismissible fade show auto-disappear-alert" data-auto-dismiss="8">
>>>>>>> origin/main
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<<<<<<< HEAD
=======
<script>
// Module 2 Feature 5: Disappearing Notifications Countdown, Hover-Pause & Persistence
(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    function dismissToast(el) {
        if (!el || el.dataset.dismissed === '1') return;
        el.dataset.dismissed = '1';
        el.classList.add('is-hiding');

        const dismissUrl = el.dataset.dismissUrl;
        if (dismissUrl) {
            fetch(dismissUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).catch(() => {});
        }

        setTimeout(() => el.remove(), 380);
    }

    document.querySelectorAll('.disappearing-toast').forEach(toast => {
        const totalSeconds = Math.max(3, parseInt(toast.dataset.duration || '6', 10));
        let remainingMs = totalSeconds * 1000;
        let paused = false;
        const bar = toast.querySelector('.disappearing-toast-bar');
        const secLabel = toast.querySelector('.toast-seconds');

        toast.addEventListener('mouseenter', () => { paused = true; });
        toast.addEventListener('mouseleave', () => { paused = false; });
        toast.querySelector('.toast-close-btn')?.addEventListener('click', () => dismissToast(toast));

        const tickMs = 100;
        const timer = setInterval(() => {
            if (toast.dataset.dismissed === '1') {
                clearInterval(timer);
                return;
            }
            if (paused) return;

            remainingMs -= tickMs;
            if (bar) {
                bar.style.transform = 'scaleX(' + Math.max(0, remainingMs / (totalSeconds * 1000)) + ')';
            }
            if (secLabel) {
                secLabel.textContent = Math.max(0, Math.ceil(remainingMs / 1000));
            }
            if (remainingMs <= 0) {
                clearInterval(timer);
                dismissToast(toast);
            }
        }, tickMs);
    });

    // Auto-disappear standard flash alerts cleanly
    document.querySelectorAll('.auto-disappear-alert').forEach(alertEl => {
        const secs = parseInt(alertEl.dataset.autoDismiss || '6', 10);
        setTimeout(() => {
            if (window.bootstrap && bootstrap.Alert) {
                bootstrap.Alert.getOrCreateInstance(alertEl).close();
            } else {
                alertEl.remove();
            }
        }, secs * 1000);
    });
})();
</script>
>>>>>>> origin/main
@stack('scripts')
</body>
</html>
