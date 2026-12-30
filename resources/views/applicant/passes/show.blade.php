@extends('layouts.app')

@section('title', 'Digital Bus Pass - ' . $busPass->pass_number)

@section('content')
<div class="no-print d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-navy mb-1"><i class="bi bi-qr-code text-primary me-2"></i> Digital Bus Pass Card</h3>
        <p class="text-muted small mb-0">Present this electronic pass during transit or print a physical copy.</p>
    </div>
    <div class="d-flex gap-2 mt-3 mt-md-0">
        <button type="button" class="btn btn-primary shadow-sm" onclick="window.print()">
            <i class="bi bi-printer-fill me-1"></i> Print / Save as PDF
        </button>
        @if($busPass->isExpired() || \Carbon\Carbon::today()->diffInDays($busPass->valid_until, false) <= 10)
            <a href="{{ route('applicant.passes.renew', $busPass->id) }}" class="btn btn-warning text-dark fw-bold">
                <i class="bi bi-arrow-repeat me-1"></i> Request Renewal
            </a>
        @endif
        <a href="{{ route('applicant.dashboard') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Dashboard
        </a>
    </div>
</div>

<!-- Digital Bus Pass Card Layout -->
<div class="bus-pass-card mb-5">
    <!-- Pass Header -->
    <div class="bus-pass-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <i class="bi bi-bus-front-fill fs-2 text-warning me-2"></i>
            <div>
                <h5 class="fw-bold mb-0 text-white letter-spacing">MARWADI UNIVERSITY</h5>
                <small class="text-light opacity-75">OFFICIAL CAMPUS BUS PASS</small>
            </div>
        </div>
        <div class="text-end">
            <span class="badge bg-warning text-dark fw-bold px-3 py-1">
                {{ strtoupper($busPass->application->user_category ?: 'student') }} &bull; {{ $busPass->application->duration_days ?: 30 }} DAYS
            </span>
        </div>
    </div>

    <!-- Pass Body -->
    <div class="p-4 bg-white">
        <div class="row align-items-center g-3">
            <!-- Photo -->
            <div class="col-auto">
                <div class="pass-photo-box">
                    <img src="{{ $busPass->application->photograph_url }}" alt="Holder Photo">
                </div>
            </div>

            <!-- Details -->
            <div class="col">
                <div class="mb-2">
                    <span class="text-muted small d-block">PASS NUMBER</span>
                    <span class="fw-bold fs-4 text-primary font-monospace">{{ $busPass->pass_number }}</span>
                </div>
                <div class="mb-2">
                    <span class="text-muted small d-block">PASS HOLDER</span>
                    <span class="fw-bold fs-5 text-dark">{{ $busPass->application->full_name }}</span>
                    <span class="badge bg-secondary-subtle text-secondary small ms-1">{{ ucfirst($busPass->application->user_category ?: 'student') }}</span>
                </div>
                <div>
                    <span class="text-muted small d-block">AUTHORIZED ROUTE</span>
                    <span class="fw-semibold text-navy">{{ $busPass->application->busRoute->route_name }}</span>
                    <div class="small text-muted">{{ $busPass->application->busRoute->source }} ➔ {{ $busPass->application->busRoute->destination }}</div>
                </div>
            </div>

            <!-- QR Code -->
            <div class="col-auto text-center">
                <div class="pass-qr-box mb-1">
                    {!! $qrCode !!}
                </div>
                <span class="d-block small text-muted" style="font-size: 0.65rem;">SCAN TO VERIFY</span>
            </div>
        </div>

        <hr class="my-3">

        <!-- Pass Validity & Pricing Details -->
        <div class="row g-2 text-center text-md-start small">
            <div class="col-6 col-md-3">
                <span class="text-muted d-block">VALID FROM</span>
                <span class="fw-bold">{{ \Carbon\Carbon::parse($busPass->valid_from)->format('d M Y') }}</span>
            </div>
            <div class="col-6 col-md-3">
                <span class="text-muted d-block">VALID UNTIL</span>
                <span class="fw-bold text-danger">{{ \Carbon\Carbon::parse($busPass->valid_until)->format('d M Y') }}</span>
            </div>
            <div class="col-6 col-md-3">
                <span class="text-muted d-block">FARE PAID</span>
                <span class="fw-bold text-success fs-6">₹{{ number_format($busPass->application->final_amount ?: $busPass->application->base_price, 2) }}</span>
            </div>
            <div class="col-6 col-md-3 text-md-end">
                <span class="text-muted d-block">PASS STATUS</span>
                @if($busPass->isActive())
                    <span class="badge bg-success px-2 py-1">ACTIVE</span>
                @elseif($busPass->isExpired())
                    <span class="badge bg-secondary px-2 py-1">EXPIRED</span>
                @else
                    <span class="badge bg-danger px-2 py-1">REVOKED</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Pass Footer Strip -->
    <div class="bg-light px-4 py-2 border-top d-flex justify-content-between align-items-center text-muted" style="font-size: 0.75rem;">
        <span><i class="bi bi-shield-check me-1 text-primary"></i> Non-transferable &bull; Valid for daily commute from Marwadi University campus</span>
        <span>Verified Campus Transit Pass</span>
    </div>
</div>

<!-- Print instructions card (hidden when printing) -->
<div class="card card-custom p-4 no-print text-center bg-light">
    <div class="row align-items-center">
        <div class="col-md-8 text-md-start mb-3 mb-md-0">
            <h6 class="fw-bold text-navy mb-1"><i class="bi bi-info-circle-fill text-primary me-2"></i> How to use your digital pass</h6>
            <p class="small text-muted mb-0">
                You can save this page to your mobile phone or click the "Print / Save as PDF" button above. University bus conductors scan the QR code to verify validity in real time.
            </p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="{{ $verificationUrl }}" target="_blank" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-shield-check me-1"></i> Test Public Verification
            </a>
        </div>
    </div>
</div>
@endsection
