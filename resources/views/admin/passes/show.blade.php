@extends('layouts.admin')

@section('title', 'Bus Pass Details #' . $busPass->pass_number . ' - Admin Panel')

@section('content')
<div class="no-print d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h3 class="fw-bold text-navy mb-0">Bus Pass #{{ $busPass->pass_number }}</h3>
            <span class="badge-status badge-{{ $busPass->status }}">
                {{ ucfirst($busPass->status) }}
            </span>
            @if($busPass->application)
                <span class="badge bg-secondary text-uppercase px-2 py-1">
                    {{ ucfirst($busPass->application->user_category ?: 'student') }}
                </span>
            @endif
        </div>
        <small class="text-muted">Issued on {{ \Carbon\Carbon::parse($busPass->issued_at)->format('F d, Y \a\t h:i A') }}</small>
    </div>

    <div class="d-flex gap-2 mt-3 mt-md-0">
        <button type="button" class="btn btn-primary shadow-sm btn-sm" onclick="window.print()">
            <i class="bi bi-printer-fill me-1"></i> Print Bus Pass Card
        </button>
        <a href="{{ route('admin.passes.edit', $busPass->id) }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-pencil me-1"></i> Edit Pass
        </a>
        <form action="{{ route('admin.passes.destroy', $busPass->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to permanently delete Bus Pass #{{ $busPass->pass_number }}?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-trash me-1"></i> Delete Record
            </button>
        </form>
        <a href="{{ route('admin.passes.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Registry
        </a>
    </div>
</div>

<!-- Digital Bus Pass Card View (Printable) -->
<div class="bus-pass-card mb-5">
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
                {{ strtoupper($busPass->application ? ($busPass->application->user_category ?: 'STUDENT') : 'CAMPUS') }} &bull; {{ $busPass->application ? $busPass->application->duration_days : 30 }} DAYS
            </span>
        </div>
    </div>

    <div class="p-4 bg-white">
        <div class="row align-items-center g-3">
            <div class="col-auto">
                <div class="pass-photo-box">
                    <img src="{{ $busPass->application ? $busPass->application->photograph_url : asset('images/avatar-default.png') }}" alt="Holder Photo">
                </div>
            </div>

            <div class="col">
                <div class="mb-2">
                    <span class="text-muted small d-block">PASS NUMBER</span>
                    <span class="fw-bold fs-4 text-primary font-monospace">{{ $busPass->pass_number }}</span>
                </div>
                <div class="mb-2">
                    <span class="text-muted small d-block">PASS HOLDER</span>
                    <span class="fw-bold fs-5 text-dark">{{ $busPass->application ? $busPass->application->full_name : 'N/A' }}</span>
                    @if($busPass->application)
                        <span class="badge bg-secondary-subtle text-secondary small ms-1">{{ ucfirst($busPass->application->user_category ?: 'student') }}</span>
                    @endif
                </div>
                <div>
                    <span class="text-muted small d-block">AUTHORIZED ROUTE</span>
                    <span class="fw-semibold text-navy">
                        {{ $busPass->application && $busPass->application->busRoute ? $busPass->application->busRoute->route_name : 'All Lines' }}
                    </span>
                    <div class="small text-muted">
                        {{ $busPass->application && $busPass->application->busRoute ? $busPass->application->busRoute->source . ' ➔ ' . $busPass->application->busRoute->destination : '' }}
                    </div>
                </div>
            </div>

            <div class="col-auto text-center">
                <div class="pass-qr-box mb-1">
                    {!! $qrCode !!}
                </div>
                <span class="d-block small text-muted" style="font-size: 0.65rem;">SCAN TO VERIFY</span>
            </div>
        </div>

        <hr class="my-3">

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
                <span class="fw-bold text-success fs-6">₹{{ number_format($busPass->application ? ($busPass->application->final_amount ?: $busPass->application->base_price) : 0, 2) }}</span>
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

    <div class="bg-light px-4 py-2 border-top d-flex justify-content-between align-items-center text-muted" style="font-size: 0.75rem;">
        <span><i class="bi bi-shield-check me-1 text-primary"></i> Marwadi University Transit &bull; Non-transferable</span>
        <span>Secure Token: <code class="text-muted">{{ substr($busPass->qr_token, 0, 10) }}...</code></span>
    </div>
</div>

<!-- Application & Audit Details (Hidden during print) -->
<div class="card card-custom p-4 no-print mb-4">
    <h5 class="fw-bold text-navy mb-3 pb-2 border-bottom">
        <i class="bi bi-file-earmark-text text-primary me-2"></i> Linked Application & Commuter Record
    </h5>
    <div class="row g-3">
        <div class="col-md-4">
            <span class="text-muted small d-block">Linked Application:</span>
            @if($busPass->application)
                <a href="{{ route('admin.applications.show', $busPass->application->id) }}" class="fw-bold">
                    {{ $busPass->application->application_number }}
                </a>
            @else
                <span class="text-muted">Directly Issued</span>
            @endif
        </div>
        <div class="col-md-4">
            <span class="text-muted small d-block">Contact Phone:</span>
            <span>{{ $busPass->application ? $busPass->application->phone : 'N/A' }}</span>
        </div>
        <div class="col-md-4">
            <span class="text-muted small d-block">Account Email:</span>
            <span>{{ $busPass->application && $busPass->application->user ? $busPass->application->user->email : 'N/A' }}</span>
        </div>
        <div class="col-12">
            <span class="text-muted small d-block">Residential Address:</span>
            <span>{{ $busPass->application ? $busPass->application->address : 'N/A' }}</span>
        </div>
    </div>
</div>
@endsection
