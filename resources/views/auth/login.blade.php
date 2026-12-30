@extends('layouts.guest')

@section('title', 'Log In - Bus Pass Management System')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="card card-custom shadow-lg border-0 overflow-hidden">
                <div class="bg-navy p-4 text-white text-center" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);">
                    <i class="bi bi-person-circle display-4 text-warning mb-2 d-block"></i>
                    <h4 class="fw-bold mb-1">Account Sign In</h4>
                    <p class="small text-white-50 mb-0">Access your applicant portal or administrative panel</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    @include('partials.alerts')

                    <!-- Quick Fill for College Project Viva -->
                    <div class="p-3 bg-light rounded-3 border mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-bold text-navy"><i class="bi bi-mortarboard-fill text-warning me-1"></i> Quick Demo Logins:</span>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-primary btn-sm flex-fill" onclick="fillCredentials('admin@buspass.test', 'password123')">
                                <i class="bi bi-shield-lock me-1"></i> Admin Demo
                            </button>
                            <button type="button" class="btn btn-outline-success btn-sm flex-fill" onclick="fillCredentials('applicant@buspass.test', 'password123')">
                                <i class="bi bi-person me-1"></i> Applicant Demo
                            </button>
                        </div>
                    </div>

                    <form action="{{ route('login.submit') }}" method="POST" id="loginForm">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus placeholder="name@example.com">
                            </div>
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-key"></i></span>
                                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required placeholder="Enter password">
                            </div>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4 form-check">
                            <input type="checkbox" name="remember" id="remember" class="form-check-input" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label small text-muted" for="remember">Keep me logged in on this browser</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold shadow-sm">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Sign In to Portal
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top">
                        <span class="text-muted small">New commuter?</span>
                        <a href="{{ route('register') }}" class="small fw-bold text-decoration-none ms-1">
                            Register a new account <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function fillCredentials(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }
</script>
@endsection
