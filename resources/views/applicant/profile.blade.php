@extends('layouts.app')

@section('title', 'My Profile - Bus Pass Portal')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h3 class="fw-bold text-navy mb-1"><i class="bi bi-person-gear text-primary me-2"></i> Account Profile</h3>
        <p class="text-muted small mb-4">Manage your profile details and account security credentials.</p>

        <div class="card card-custom shadow-sm border-0 mb-4">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('applicant.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <h5 class="fw-bold text-navy mb-3 pb-2 border-bottom">1. Contact Information</h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold">Full Legal Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Email Address</label>
                            <input type="email" id="email" class="form-control bg-light" value="{{ $user->email }}" readonly disabled>
                            <div class="form-text small">Email cannot be changed directly for security.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-semibold">Mobile Phone <span class="text-danger">*</span></label>
                            <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Account Role</label>
                            <input type="text" class="form-control bg-light text-capitalize" value="{{ $user->role }}" readonly disabled>
                        </div>
                    </div>

                    <h5 class="fw-bold text-navy mb-3 pb-2 border-bottom">2. Change Password (Optional)</h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label for="current_password" class="form-label fw-semibold">Current Password</label>
                            <input type="password" name="current_password" id="current_password" class="form-control @error('current_password') is-invalid @enderror" placeholder="Current password">
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="new_password" class="form-label fw-semibold">New Password</label>
                            <input type="password" name="new_password" id="new_password" class="form-control @error('new_password') is-invalid @enderror" placeholder="Min. 8 chars">
                            @error('new_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="new_password_confirmation" class="form-label fw-semibold">Confirm New Password</label>
                            <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control" placeholder="Re-type new password">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <button type="submit" class="btn btn-primary px-4 fw-semibold shadow-sm">
                            <i class="bi bi-save me-1"></i> Update Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
