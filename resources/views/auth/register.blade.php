@extends('layouts.guest')

@section('title', 'Applicant Registration - Bus Pass Management System')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card card-custom shadow-lg border-0 overflow-hidden">
                <div class="bg-navy p-4 text-white text-center" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);">
                    <i class="bi bi-person-plus-fill display-4 text-warning mb-2 d-block"></i>
                    <h4 class="fw-bold mb-1">Create Applicant Account</h4>
                    <p class="small text-white-50 mb-0">Sign up to apply for digital bus passes and manage renewals</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    @include('partials.alerts')

                    <form action="{{ route('register.submit') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Full Legal Name <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="e.g. Rahul Sharma">
                            </div>
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Applicant Category <span class="text-danger">*</span></label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="user_type" id="type_student" value="student" {{ old('user_type', 'student') === 'student' ? 'checked' : '' }} required>
                                    <label class="btn btn-outline-primary w-100 p-2 text-start d-flex align-items-center" for="type_student">
                                        <i class="bi bi-mortarboard-fill fs-4 me-2 text-primary"></i>
                                        <div>
                                            <div class="fw-bold">Student</div>
                                            <div class="small text-muted" style="font-size: 0.75rem;">College student</div>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="user_type" id="type_faculty" value="faculty" {{ old('user_type') === 'faculty' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-primary w-100 p-2 text-start d-flex align-items-center" for="type_faculty">
                                        <i class="bi bi-briefcase-fill fs-4 me-2 text-primary"></i>
                                        <div>
                                            <div class="fw-bold">Faculty</div>
                                            <div class="small text-muted" style="font-size: 0.75rem;">University staff</div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            @error('user_type')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="you@example.com">
                                </div>
                                @error('email')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-semibold">Mobile Number <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-phone"></i></span>
                                    <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" required placeholder="10-digit number">
                                </div>
                                @error('phone')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="password" class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required placeholder="Min. 8 characters">
                                </div>
                                @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label fw-semibold">Confirm Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-shield-check"></i></span>
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required placeholder="Re-type password">
                                </div>
                            </div>
                        </div>

                        <div class="mb-4 form-check">
                            <input type="checkbox" name="terms" id="terms" class="form-check-input" required checked>
                            <label class="form-check-label small text-muted" for="terms">
                                I confirm that all provided details and identity documents are authentic.
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold shadow-sm">
                            <i class="bi bi-check2-circle me-1"></i> Complete Registration
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top">
                        <span class="text-muted small">Already have an account?</span>
                        <a href="{{ route('login') }}" class="small fw-bold text-decoration-none ms-1">
                            Sign In Here <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
