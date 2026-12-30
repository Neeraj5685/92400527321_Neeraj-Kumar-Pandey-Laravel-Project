@extends('layouts.guest')

@section('title', '404 Not Found - Bus Pass Management System')

@section('content')
<div class="container py-5 text-center">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-custom p-5 border-0 shadow-sm">
                <i class="bi bi-question-circle-fill text-warning display-1 mb-3"></i>
                <h2 class="fw-bold text-navy">404 - Page Not Found</h2>
                <p class="text-muted mb-4">
                    The requested page, bus pass, or transit record could not be found. It may have been removed or the URL is incorrect.
                </p>
                <div>
                    <a href="{{ route('home') }}" class="btn btn-primary px-4 me-2">
                        <i class="bi bi-house-door me-1"></i> Return Home
                    </a>
                    <a href="{{ route('routes.and.types') }}" class="btn btn-outline-secondary">Browse Routes</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
