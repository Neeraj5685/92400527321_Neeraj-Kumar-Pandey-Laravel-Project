@extends('layouts.guest')

@section('title', 'Pass Verification - Bus Pass Management System')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card card-custom shadow-lg overflow-hidden border-0">
                <div class="bus-pass-header text-center py-4 text-white">
                    <i class="bi bi-shield-check display-4 text-warning mb-2 d-block"></i>
                    <h3 class="fw-bold mb-1">Transit Pass Verification</h3>
                    <p class="small mb-0 text-white-50">Official Server-Side Authenticity Verification</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    @if(!$busPass)
                        <div class="text-center py-4">
                            <i class="bi bi-x-circle-fill display-1 text-danger mb-3 d-block"></i>
                            <h4 class="fw-bold text-danger">Invalid Pass Token</h4>
                            <p class="text-muted">
                                No bus pass matching this QR verification token was found in the transit database.
                                This pass might be counterfeit or has been purged.
                            </p>
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary mt-3">
                                <i class="bi bi-arrow-left me-1"></i> Return to Homepage
                            </a>
                        </div>
                    @else
                        <!-- Status Banner -->
                        <div class="text-center mb-4">
                            @if($busPass->status === 'active' && \Carbon\Carbon::today()->lte($busPass->valid_until))
                                <div class="p-3 rounded-4 bg-success bg-opacity-10 border border-success border-2 mb-3">
                                    <i class="bi bi-patch-check-fill fs-1 text-success d-block mb-1"></i>
                                    <h4 class="fw-bold text-success mb-0">PASS IS CURRENTLY VALID</h4>
                                    <small class="text-success fw-semibold">Active & Authorized for Transit</small>
                                </div>
                            @elseif($busPass->status === 'expired' || \Carbon\Carbon::today()->gt($busPass->valid_until))
                                <div class="p-3 rounded-4 bg-secondary bg-opacity-10 border border-secondary border-2 mb-3">
                                    <i class="bi bi-clock-history fs-1 text-secondary d-block mb-1"></i>
                                    <h4 class="fw-bold text-secondary mb-0">PASS HAS EXPIRED</h4>
                                    <small class="text-muted">Expired on {{ \Carbon\Carbon::parse($busPass->valid_until)->format('F d, Y') }}</small>
                                </div>
                            @else
                                <div class="p-3 rounded-4 bg-danger bg-opacity-10 border border-danger border-2 mb-3">
                                    <i class="bi bi-slash-circle-fill fs-1 text-danger d-block mb-1"></i>
                                    <h4 class="fw-bold text-danger mb-0">PASS HAS BEEN REVOKED</h4>
                                    <small class="text-danger fw-semibold">Revoked by Transit Administration</small>
                                </div>
                            @endif
                        </div>

                        <!-- Verified Details -->
                        <div class="list-group list-group-flush border rounded-3 mb-4">
                            <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted small">Pass Number:</span>
                                <span class="fw-bold fs-6 text-primary">{{ $busPass->pass_number }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted small">Pass Holder:</span>
                                <span class="fw-bold text-dark">{{ $busPass->application ? $busPass->application->full_name : 'N/A' }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted small">Authorized Route:</span>
                                <span class="fw-bold text-end">
                                    {{ $busPass->application && $busPass->application->busRoute ? $busPass->application->busRoute->route_name : 'Standard Transit' }}
                                </span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted small">Transit Segment:</span>
                                <span class="small text-end text-muted">
                                    {{ $busPass->application && $busPass->application->busRoute ? $busPass->application->busRoute->source . ' ➔ ' . $busPass->application->busRoute->destination : 'N/A' }}
                                </span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted small">Pass Category:</span>
                                <span class="badge bg-primary">
                                    {{ $busPass->application && $busPass->application->passType ? $busPass->application->passType->name : 'Standard' }}
                                </span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted small">Issued Date:</span>
                                <span>{{ \Carbon\Carbon::parse($busPass->issued_at)->format('M d, Y') }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center py-3 bg-light">
                                <span class="text-muted small">Validity Period:</span>
                                <span class="fw-bold text-dark">
                                    {{ \Carbon\Carbon::parse($busPass->valid_from)->format('M d, Y') }} &mdash; {{ \Carbon\Carbon::parse($busPass->valid_until)->format('M d, Y') }}
                                </span>
                            </div>
                        </div>

                        <!-- Security Note -->
                        <div class="alert alert-light border small text-muted text-center mb-0">
                            <i class="bi bi-lock-fill text-primary me-1"></i>
                            Verified in real-time from the central database. Private applicant files & contact details are protected and omitted from this public verification view.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
