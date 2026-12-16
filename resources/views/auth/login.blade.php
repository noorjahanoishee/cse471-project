@extends('layouts.app')
@section('title', 'Login — Bracu Ride Share')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card p-4">
            <h4 class="fw-bold text-primary mb-1">Welcome Back</h4>
            <p class="text-muted small mb-4">Sign in with your BRAC University account.</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">University Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="name@g.bracu.ac.bd" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label small" for="remember">Keep me logged in</label>
                </div>
                <button class="btn btn-primary w-100 fw-semibold">Login</button>
            </form>

            <hr>
            <div class="small text-muted">
                <strong>Quick Demo Accounts</strong> (Password: <code>password123</code>):
                <ul class="mt-1 mb-2 ps-3">
                    <li>Admin: <code>admin@bracu.ac.bd</code></li>
                    <li>Approved Driver: <code>sazal.driver@g.bracu.ac.bd</code></li>
                    <li>Pending Driver: <code>nafis.driver@g.bracu.ac.bd</code></li>
                    <li>Rider: <code>lamisa.rider@g.bracu.ac.bd</code></li>
                </ul>
                New student? <a href="{{ route('register') }}">Create an account</a>
            </div>
        </div>
    </div>
</div>
@endsection
