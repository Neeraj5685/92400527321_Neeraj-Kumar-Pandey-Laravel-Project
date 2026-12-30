@extends('layouts.app')

@section('title', 'Applicant Dashboard - Bus Pass Management System')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col-md-8">
        <div class="d-flex align-items-center gap-2 mb-1">
            <h2 class="fw-bold text-navy mb-0">Welcome back, {{ Auth::user()->name }}!</h2>
            @if(Auth::user()->isFaculty())
                <span class="badge bg-purple text-dark border px-2 py-1"><i class="bi bi-briefcase me-1"></i> Faculty Portal</span>
            @else
                <span class="badge bg-primary-subtle text-primary border px-2 py-1"><i class="bi bi-mortarboard me-1"></i> Student Portal</span>
            @endif
        </div>
        <p class="text-muted mb-0">
            @if(Auth::user()->isFaculty())
                Marwadi University Faculty Account &bull; Eligible for 10% discount on 90-day semester passes.
            @else
                Marwadi University Student Account &bull; Eligible for 20% discount on 90-day semester passes.
            @endif
        </p>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="{{ route('applicant.applications.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> Apply For New Pass
        </a>
    </div>
</div>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom p-3 card-hover border-start border-primary border-4">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-light-blue text-primary me-3">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Applications</div>
                    <h3 class="fw-bold mb-0 text-navy">{{ $totalApplications }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom p-3 card-hover border-start border-warning border-4">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning me-3">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <div class="text-muted small">Under Review</div>
                    <h3 class="fw-bold mb-0 text-warning">{{ $pendingCount }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom p-3 card-hover border-start border-success border-4">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                    <i class="bi bi-patch-check"></i>
                </div>
                <div>
                    <div class="text-muted small">Approved Passes</div>
                    <h3 class="fw-bold mb-0 text-success">{{ $approvedCount }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom p-3 card-hover border-start border-secondary border-4">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-secondary bg-opacity-10 text-secondary me-3">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div>
                    <div class="text-muted small">Expired Passes</div>
                    <h3 class="fw-bold mb-0 text-secondary">{{ $expiredCount }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Active Pass Quick Showcase -->
@if($activePass)
    <div class="card card-custom mb-4 border-primary border-2 shadow-sm overflow-hidden">
        <div class="bg-navy p-3 text-white d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);">
            <div class="d-flex align-items-center">
                <i class="bi bi-credit-card-2-front-fill fs-4 text-warning me-2"></i>
                <h5 class="fw-bold mb-0">Active Digital Bus Pass</h5>
            </div>
            <span class="badge bg-success px-3 py-1">VALID & ACTIVE</span>
        </div>
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Pass Number:</span>
                            <span class="fw-bold fs-5 text-primary">{{ $activePass->pass_number }}</span>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Pass Category:</span>
                            <span class="fw-bold">{{ $activePass->application->passType->name }}</span>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Transit Route:</span>
                            <span class="fw-semibold">{{ $activePass->application->busRoute->route_name }}</span>
                            <div class="text-muted small">{{ $activePass->application->busRoute->source }} ➔ {{ $activePass->application->busRoute->destination }}</div>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Validity Period:</span>
                            <span class="fw-bold text-dark">{{ \Carbon\Carbon::parse($activePass->valid_from)->format('d M Y') }} &mdash; {{ \Carbon\Carbon::parse($activePass->valid_until)->format('d M Y') }}</span>
                            <div class="small text-success">
                                <i class="bi bi-clock me-1"></i> Valid for {{ max(0, \Carbon\Carbon::today()->diffInDays($activePass->valid_until, false)) }} more day(s)
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-md-end mt-4 mt-md-0 border-start ps-md-4">
                    <a href="{{ route('applicant.passes.show', $activePass->id) }}" class="btn btn-primary w-100 mb-2">
                        <i class="bi bi-qr-code me-1"></i> View & Print Pass Card
                    </a>
                    @if(\Carbon\Carbon::today()->diffInDays($activePass->valid_until, false) <= 10)
                        <a href="{{ route('applicant.passes.renew', $activePass->id) }}" class="btn btn-outline-warning text-dark w-100">
                            <i class="bi bi-arrow-repeat me-1"></i> Renew Pass Early
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endif

<!-- Recent Applications Table -->
<div class="card card-custom">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold text-navy mb-0"><i class="bi bi-clock-history me-2 text-primary"></i> Recent Applications</h5>
        <a href="{{ route('applicant.applications.index') }}" class="btn btn-outline-primary btn-sm">
            View All Applications <i class="bi bi-arrow-right"></i>
        </a>
    </div>
    <div class="card-body p-0">
        @if($recentApplications->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                <p class="mb-3">You haven't submitted any bus pass applications yet.</p>
                <a href="{{ route('applicant.applications.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i> Submit First Application
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Application #</th>
                            <th>Route</th>
                            <th>Pass Category</th>
                            <th>Applied Date</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentApplications as $app)
                            <tr>
                                <td>
                                    <a href="{{ route('applicant.applications.show', $app->id) }}" class="fw-bold text-decoration-none">
                                        {{ $app->application_number }}
                                    </a>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $app->busRoute->route_name }}</div>
                                    <small class="text-muted">{{ $app->busRoute->source }} ➔ {{ $app->busRoute->destination }}</small>
                                </td>
                                <td>{{ $app->passType->name }}</td>
                                <td>{{ \Carbon\Carbon::parse($app->applied_at)->format('d M Y') }}</td>
                                <td>
                                    <span class="badge-status badge-{{ $app->status }}">
                                        @if($app->status === 'approved') <i class="bi bi-check-circle-fill"></i>
                                        @elseif($app->status === 'pending') <i class="bi bi-hourglass-split"></i>
                                        @elseif($app->status === 'rejected') <i class="bi bi-x-circle-fill"></i>
                                        @else <i class="bi bi-clock-history"></i>
                                        @endif
                                        {{ $app->status }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('applicant.applications.show', $app->id) }}" class="btn btn-outline-secondary" title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($app->isPending())
                                            <a href="{{ route('applicant.applications.edit', $app->id) }}" class="btn btn-outline-primary" title="Edit Application">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endif
                                        @if($app->isApproved() && $app->busPass)
                                            <a href="{{ route('applicant.passes.show', $app->busPass->id) }}" class="btn btn-outline-success" title="View Digital Pass">
                                                <i class="bi bi-qr-code"></i> Pass
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
