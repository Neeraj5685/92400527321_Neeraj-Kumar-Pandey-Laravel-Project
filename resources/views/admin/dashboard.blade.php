@extends('layouts.admin')

@section('title', 'Administrator Dashboard - Bus Pass System')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-navy mb-1"><i class="bi bi-speedometer2 text-primary me-2"></i> Transit Operations Dashboard</h2>
        <p class="text-muted small mb-0">Live statistics and administration metrics across the municipal bus transit network.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.passes.create') }}" class="btn btn-primary shadow-sm btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Issue Pass Manually
        </a>
        <a href="{{ route('admin.applications.index') }}?status=pending" class="btn btn-warning btn-sm text-dark fw-bold">
            <i class="bi bi-hourglass-split me-1"></i> Pending Applications ({{ $pendingApplications }})
        </a>
    </div>
</div>

<!-- Primary Statistics Grid -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom p-3 card-hover border-start border-primary border-4">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-light-blue text-primary me-3">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Registered Applicants</div>
                    <h3 class="fw-bold mb-0 text-navy">{{ $totalApplicants }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom p-3 card-hover border-start border-info border-4">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-info bg-opacity-10 text-info me-3">
                    <i class="bi bi-file-earmark-text-fill"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Applications</div>
                    <h3 class="fw-bold mb-0 text-dark">{{ $totalApplications }}</h3>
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
                    <div class="text-muted small">Pending Review</div>
                    <h3 class="fw-bold mb-0 text-warning">{{ $pendingApplications }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom p-3 card-hover border-start border-success border-4">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                    <i class="bi bi-patch-check-fill"></i>
                </div>
                <div>
                    <div class="text-muted small">Active Passes</div>
                    <h3 class="fw-bold mb-0 text-success">{{ $activePasses }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Secondary Metrics Row -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom p-3 border-start border-danger border-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small">Rejected Applications</span>
                    <h4 class="fw-bold mb-0 text-danger">{{ $rejectedApplications }}</h4>
                </div>
                <i class="bi bi-x-circle text-danger fs-3"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom p-3 border-start border-secondary border-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small">Expired Passes</span>
                    <h4 class="fw-bold mb-0 text-secondary">{{ $expiredPasses }}</h4>
                </div>
                <i class="bi bi-clock-history text-secondary fs-3"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom p-3 border-start border-warning border-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small">Expiring Next 7 Days</span>
                    <h4 class="fw-bold mb-0 text-warning">{{ $expiringSoon }}</h4>
                </div>
                <i class="bi bi-exclamation-circle text-warning fs-3"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom p-3 border-start border-primary border-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small">Pending Renewals</span>
                    <h4 class="fw-bold mb-0 text-primary">{{ $pendingRenewals }}</h4>
                </div>
                <i class="bi bi-arrow-repeat text-primary fs-3"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions & Recent Applications -->
<div class="row g-4">
    <!-- Recent Applications -->
    <div class="col-lg-8">
        <div class="card card-custom h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold text-navy mb-0"><i class="bi bi-inbox-fill text-primary me-2"></i> Recent Applications</h5>
                <a href="{{ route('admin.applications.index') }}" class="btn btn-outline-primary btn-sm">
                    View All <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="card-body p-0">
                @if($recentApplications->isEmpty())
                    <div class="p-5 text-center text-muted">No applications submitted yet.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Application #</th>
                                    <th>Applicant Name</th>
                                    <th>Route</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentApplications as $app)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.applications.show', $app->id) }}" class="fw-bold text-decoration-none">
                                                {{ $app->application_number }}
                                            </a>
                                        </td>
                                        <td>
                                            <div class="fw-semibold">{{ $app->full_name }}</div>
                                            <small class="text-muted">{{ $app->phone }}</small>
                                        </td>
                                        <td>
                                            <small class="fw-semibold">{{ $app->busRoute->route_name }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">{{ $app->passType->name }}</span>
                                        </td>
                                        <td>
                                            <span class="badge-status badge-{{ $app->status }}">
                                                {{ $app->status }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('admin.applications.show', $app->id) }}" class="btn btn-sm btn-outline-secondary">
                                                <i class="bi bi-eye"></i> Review
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Shortcuts & System Status -->
    <div class="col-lg-4">
        <div class="card card-custom p-4 mb-4">
            <h5 class="fw-bold text-navy mb-3"><i class="bi bi-lightning-charge-fill text-warning me-2"></i> Quick Operations</h5>
            <div class="d-grid gap-2">
                <a href="{{ route('admin.passes.create') }}" class="btn btn-primary text-start">
                    <i class="bi bi-plus-circle me-2"></i> Issue New Bus Pass
                </a>
                <a href="{{ route('admin.applications.index') }}?status=pending" class="btn btn-outline-warning text-dark text-start">
                    <i class="bi bi-hourglass-split me-2"></i> Process Pending Submissions
                </a>
                <a href="{{ route('admin.passes.renewals') }}" class="btn btn-outline-primary text-start">
                    <i class="bi bi-arrow-repeat me-2"></i> Review Pass Renewals
                </a>
                <a href="{{ route('admin.passes.expired') }}" class="btn btn-outline-secondary text-start">
                    <i class="bi bi-clock-history me-2"></i> View Expired Pass Register
                </a>
                <a href="{{ route('admin.routes.create') }}" class="btn btn-outline-success text-start">
                    <i class="bi bi-signpost-2 me-2"></i> Add New Bus Route
                </a>
                <a href="{{ route('admin.pass-types.index') }}" class="btn btn-outline-info text-start">
                    <i class="bi bi-tags me-2"></i> Manage Pass Categories & Discounts
                </a>
            </div>
        </div>

        <div class="card card-custom p-4 bg-light border">
            <h6 class="fw-bold text-navy mb-2"><i class="bi bi-info-circle text-primary me-2"></i> Network Configuration</h6>
            <div class="d-flex justify-content-between py-2 border-bottom small">
                <span>Active Transit Corridors:</span>
                <a href="{{ route('admin.routes.index') }}" class="fw-bold text-decoration-none">{{ $totalRoutes }} Routes</a>
            </div>
            <div class="d-flex justify-content-between py-2 border-bottom small">
                <span>Pass Categories:</span>
                <a href="{{ route('admin.pass-types.index') }}" class="fw-bold text-decoration-none">{{ $totalPassTypes }} Categories</a>
            </div>
            <div class="d-flex justify-content-between py-2 small">
                <span>Database Status:</span>
                <span class="badge bg-success">MySQL Connected</span>
            </div>
        </div>
    </div>
</div>
@endsection
