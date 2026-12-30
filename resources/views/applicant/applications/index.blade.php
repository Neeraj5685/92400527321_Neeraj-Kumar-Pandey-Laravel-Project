@extends('layouts.app')

@section('title', 'My Bus Pass Applications - Bus Pass Portal')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-navy mb-1"><i class="bi bi-collection-fill text-primary me-2"></i> My Pass Applications</h3>
        <p class="text-muted small mb-0">Track application statuses, view issued passes, or update pending submissions.</p>
    </div>
    <a href="{{ route('applicant.applications.create') }}" class="btn btn-primary shadow-sm mt-3 mt-md-0">
        <i class="bi bi-plus-circle me-1"></i> New Application
    </a>
</div>

<!-- Search & Filter Card -->
<div class="card card-custom p-3 mb-4">
    <form method="GET" action="{{ route('applicant.applications.index') }}" class="row g-2 align-items-center">
        <div class="col-md-4">
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Search by app #, purpose..." value="{{ $search }}">
            </div>
        </div>

        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">-- All Statuses --</option>
                <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending Review</option>
                <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>Approved / Active</option>
                <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                <option value="expired" {{ $status === 'expired' ? 'selected' : '' }}>Expired</option>
            </select>
        </div>

        <div class="col-md-3">
            <select name="route_id" class="form-select">
                <option value="">-- All Routes --</option>
                @foreach($routes as $r)
                    <option value="{{ $r->id }}" {{ $routeId == $r->id ? 'selected' : '' }}>{{ $r->route_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-primary flex-fill">Filter</button>
            @if($search || $status || $routeId || $passTypeId)
                <a href="{{ route('applicant.applications.index') }}" class="btn btn-outline-secondary" title="Reset Filters">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Applications Table Card -->
<div class="card card-custom">
    <div class="card-body p-0">
        @if($applications->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                <h5>No applications found</h5>
                <p class="small mb-3">There are no bus pass applications matching your filter criteria.</p>
                <a href="{{ route('applicant.applications.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i> Apply for a Bus Pass
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Application #</th>
                            <th>Applicant</th>
                            <th>Bus Route</th>
                            <th>Duration & Fare</th>
                            <th>Applied Date</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($applications as $app)
                            <tr>
                                <td>
                                    <a href="{{ route('applicant.applications.show', $app->id) }}" class="fw-bold text-decoration-none">
                                        {{ $app->application_number }}
                                    </a>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $app->full_name }}</div>
                                    <small class="text-muted">{{ ucfirst($app->user_category ?: 'student') }}</small>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $app->busRoute->route_name }}</div>
                                    <small class="text-muted">{{ $app->busRoute->source }} ➔ {{ $app->busRoute->destination }}</small>
                                </td>
                                <td>
                                    <div class="fw-bold text-navy">₹{{ number_format($app->final_amount ?: $app->base_price, 2) }}</div>
                                    <small class="text-muted">{{ $app->duration_days ?: 30 }} Days ({{ number_format($app->discount_percentage, 0) }}% off)</small>
                                </td>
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
                                            <i class="bi bi-eye"></i> Details
                                        </a>

                                        @if($app->isPending())
                                            <a href="{{ route('applicant.applications.edit', $app->id) }}" class="btn btn-outline-primary" title="Edit Application">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('applicant.applications.destroy', $app->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to cancel and delete this pending application?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Cancel Application">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif

                                        @if($app->isApproved() && $app->busPass)
                                            <a href="{{ route('applicant.passes.show', $app->busPass->id) }}" class="btn btn-success" title="View Digital Pass">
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

            <!-- Pagination -->
            @if($applications->hasPages())
                <div class="p-3 border-top d-flex justify-content-end">
                    {{ $applications->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
