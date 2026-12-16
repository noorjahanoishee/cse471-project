@extends('layouts.app')
@section('title', 'Verify University Email')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card p-4 text-center">
            <i class="bi bi-envelope-check text-primary display-4 mb-3"></i>
            <h4 class="fw-bold">Verify Your BRAC University Email</h4>
            <p class="text-muted">
                We sent a verification link to <strong>{{ $user->email }}</strong> to confirm you are a BRAC University student.
            </p>
            <div class="alert alert-info text-start small">
                <strong>Local Development Mode:</strong> Because `php artisan serve` runs locally without an SMTP mail server, you can click the verification button below directly:
                <div class="mt-2">
                    <a href="{{ route('verification.verify', $user->verification_token) }}" class="btn btn-success btn-sm">
                        <i class="bi bi-check2-circle me-1"></i>Verify {{ $user->email }} Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
