<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    @if(!auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('rides.index') }}">Available Rides</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('bookings.index') }}">My Bookings</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('fare-ledger.index') }}">Fare Ledger</a>
                        </li>
                    @endif
                    @if(auth()->user()->isApprovedDriver())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('rides.create') }}">Post a Ride</a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('calculator.index') }}">
                            <i class="bi bi-calculator me-1"></i>Fare Estimator
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('profile.edit') }}">Profile & Vehicle</a>
                    </li>
                </ul>

                @php
                    $notifications = auth()->user()->systemNotifications()->visible()->take(5)->get();
                    $unreadCount = auth()->user()->systemNotifications()->visible()->where('is_read', false)->count();
                @endphp

                <ul class="navbar-nav align-items-center gap-2">
                    <li class="nav-item dropdown">
                        <a class="nav-link position-relative" href="#" data-bs-toggle="dropdown" aria-label="Notifications, {{ $unreadCount }} unread">
                            <i class="bi bi-bell-fill fs-5"></i>
                            @if($unreadCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    {{ $unreadCount }}
                                </span>
                            @endif
                        </a>
                        <div class="dropdown-menu dropdown-menu-end p-2 shadow" style="min-width: 340px; max-width: min(94vw, 420px);">
                            <div class="d-flex justify-content-between align-items-center px-2 pb-2 border-bottom">
                                <strong class="small">System Notifications</strong>
                                <div class="d-flex gap-2">
                                @if($unreadCount > 0)
                                    <form method="POST" action="{{ route('notifications.read') }}">
                                        @csrf
                                        <button class="btn btn-link btn-sm p-0 text-decoration-none">Mark all read</button>
                                    </form>
                                @endif
                                    <form method="POST" action="{{ route('notifications.clear-all') }}">
                                        @csrf
                                        <button class="btn btn-link btn-sm p-0 text-decoration-none text-danger">Clear available</button>
                                    </form>
                                </div>
                            </div>
                            @forelse($notifications as $n)
                                <div class="p-2 border-bottom {{ $n->is_read ? 'opacity-75' : 'bg-light' }}">
                                    <div class="d-flex justify-content-between gap-2">
                                        <div class="fw-semibold small">{{ $n->title }}</div>
                                        @if($n->is_important)
                                            <span class="badge bg-danger flex-shrink-0">Important</span>
                                        @endif
                                    </div>
                                    <div class="text-muted small">{{ $n->message }}</div>
                                    <div class="d-flex justify-content-between align-items-center mt-1">
                                        <span class="small text-muted">{{ $n->created_at->diffForHumans() }}
                                            @if(!$n->is_read)
                                                · Unread
                                            @endif
                                        </span>
                                        <div class="d-flex gap-2">
                                            @if(!$n->is_read)
                                                <form method="POST" action="{{ route('notifications.mark-read', $n) }}">
                                                    @csrf
                                                    <button class="btn btn-link btn-sm p-0 text-decoration-none">Acknowledge</button>
                                                </form>
                                            @endif
                                            @if(!$n->is_important || $n->is_read)
                                                <form method="POST" action="{{ route('notifications.clear', $n) }}">
                                                    @csrf
                                                    <button class="btn btn-link btn-sm p-0 text-decoration-none text-danger">Clear</button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="p-3 text-center text-muted small">No notifications yet.</div>
                            @endforelse
                        </div>
                    </li>
                    <li class="nav-item">
                        <span class="badge bg-light text-primary text-uppercase">{{ auth()->user()->role }}</span>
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

<main class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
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
@stack('scripts')
</body>
</html>
