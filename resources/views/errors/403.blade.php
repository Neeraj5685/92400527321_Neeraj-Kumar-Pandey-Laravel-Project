@extends('layouts.guest')

@section('title', '403 Forbidden - Bus Pass Management System')

@section('content')
<div class="container py-5 text-center">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-custom p-5 border-0 shadow-sm">
                <i class="bi bi-shield-slash-fill text-danger display-1 mb-3"></i>
                <h2 class="fw-bold text-navy">403 - Access Forbidden</h2>
                <p class="text-muted mb-4">
                    {{ $exception->getMessage() ?: 'You do not have administrative permission or authorization to access this protected resource.' }}
                </p>
                <div>
                    <a href="{{ route('home') }}" class="btn btn-primary px-4 me-2">
                        <i class="bi bi-house-door me-1"></i> Return Home
                    </a>
                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Admin Dashboard</a>
                        @else
                            <a href="{{ route('applicant.dashboard') }}" class="btn btn-outline-secondary">My Dashboard</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
