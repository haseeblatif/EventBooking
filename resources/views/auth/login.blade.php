@extends('layouts.app')
@section('title', 'Login')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="text-center mb-4">
            <i class="bi bi-calendar-event-fill text-primary" style="font-size:2.5rem"></i>
            <h2 class="mt-2 fw-bold">Welcome back</h2>
            <p class="text-muted">Sign in to your EventBook account</p>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('login') }}" method="POST" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-medium">Email Address</label>
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="you@example.com" autofocus required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Password</label>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Your password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4 d-flex align-items-center justify-content-between">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                   {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label text-muted" for="remember">Remember me</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">
                        Sign In
                    </button>
                </form>

                <div class="mt-3 p-3 bg-light rounded small">
                    <strong>Test credentials:</strong><br>
                    admin@example.com / password123<br>
                    test@example.com &nbsp;/ password123
                </div>
            </div>
        </div>

        <p class="text-center mt-3 text-muted">
            Don't have an account?
            <a href="{{ route('register') }}" class="fw-medium">Register free</a>
        </p>
    </div>
</div>
@endsection
