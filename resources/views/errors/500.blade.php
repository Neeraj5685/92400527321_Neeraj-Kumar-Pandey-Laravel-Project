@extends('layouts.guest')

@section('title', '500 Server Error - Bus Pass Management System')

@section('content')
<div class="container py-5 text-center">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-custom p-5 border-0 shadow-sm">
                <i class="bi bi-exclamation-triangle-fill text-danger display-1 mb-3"></i>
                <h2 class="fw-bold text-navy">500 - Server Error</h2>
                <p class="text-muted mb-4">
                    An internal error occurred while processing transit records. Please try again in a few moments.
                </p>
                <div>
                    <a href="{{ route('home') }}" class="btn btn-primary px-4">
                        <i class="bi bi-house-door me-1"></i> Return Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
