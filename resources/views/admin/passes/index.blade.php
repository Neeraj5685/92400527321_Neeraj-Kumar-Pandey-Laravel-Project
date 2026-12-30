@extends('layouts.admin')

@section('title', 'All Bus Pass Records - Admin Panel')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-navy mb-1"><i class="bi bi-card-heading text-primary me-2"></i> All Bus Pass Records</h3>
        <p class="text-muted small mb-0">Complete master registry of all issued, active, expired, and revoked bus passes.</p>
    </div>
    <div class="d-flex gap-2 mt-3 mt-md-0">
        <a href="{{ route('admin.passes.create') }}" class="btn btn-primary shadow-sm btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Issue New Pass
        </a>
        <a href="{{ route('admin.passes.expired') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-clock-history me-1"></i> Expired Register
        </a>
    </div>
</div>

<!-- Search & Filtering Card -->
<div class="card card-custom p-3 mb-4">
    <form method="GET" action="{{ route('admin.passes.index') }}" class="row g-2 align-items-center">
        <div class="col-md-3">
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Pass #, name, phone, email..." value="{{ $search }}">
            </div>
        </div>

        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">-- All Statuses --</option>
                <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active</option>
                <option value="expired" {{ $status === 'expired' ? 'selected' : '' }}>Expired</option>
                <option value="revoked" {{ $status === 'revoked' ? 'selected' : '' }}>Revoked</option>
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

        <div class="col-md-2">
            <select name="pass_type_id" class="form-select">
                <option value="">-- All Pass Types --</option>
                @foreach($passTypes as $pt)
                    <option value="{{ $pt->id }}" {{ $passTypeId == $pt->id ? 'selected' : '' }}>{{ $pt->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-1 d-flex gap-1">
            <button type="submit" class="btn btn-primary w-100" title="Apply Filters">
                <i class="bi bi-filter"></i>
            </button>
            @if($search || $status || $routeId || $passTypeId)
                <a href="{{ route('admin.passes.index') }}" class="btn btn-outline-secondary" title="Reset Filters">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Bus Passes Table -->
<div class="card card-custom">
    <div class="card-body p-0">
        @if($passes->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="bi bi-card-text fs-1 d-block mb-2"></i>
                <h5>No bus pass records found</h5>
                <p class="small mb-0">Try adjusting your search criteria or issue a new bus pass.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Pass Number</th>
                            <th>Applicant Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Route</th>
                            <th>Pass Type</th>
                            <th>Application Date</th>
                            <th>Valid From</th>
                            <th>Valid Until</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($passes as $pass)
                            <tr>
                                <td>{{ $pass->id }}</td>
                                <td>
                                    <a href="{{ route('admin.passes.show', $pass->id) }}" class="fw-bold text-decoration-none font-monospace">
                                        {{ $pass->pass_number }}
                                    </a>
                                </td>
                                <td class="fw-semibold">
                                    {{ $pass->application ? $pass->application->full_name : 'N/A' }}
                                </td>
                                <td class="small text-muted">
                                    {{ $pass->application && $pass->application->user ? $pass->application->user->email : 'N/A' }}
                                </td>
                                <td class="small">
                                    {{ $pass->application ? $pass->application->phone : 'N/A' }}
                                </td>
                                <td>
                                    <small class="fw-semibold">{{ $pass->application && $pass->application->busRoute ? $pass->application->busRoute->route_name : 'N/A' }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $pass->application && $pass->application->passType ? $pass->application->passType->name : 'N/A' }}
                                    </span>
                                </td>
                                <td class="small">
                                    {{ $pass->application ? \Carbon\Carbon::parse($pass->application->applied_at)->format('d/m/Y') : 'N/A' }}
                                </td>
                                <td class="small">
                                    {{ \Carbon\Carbon::parse($pass->valid_from)->format('d/m/Y') }}
                                </td>
                                <td class="small">
                                    {{ \Carbon\Carbon::parse($pass->valid_until)->format('d/m/Y') }}
                                </td>
                                <td>
                                    <span class="badge-status badge-{{ $pass->status }}">
                                        {{ $pass->status }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.passes.show', $pass->id) }}" class="btn btn-outline-secondary" title="View & Print Pass">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.passes.edit', $pass->id) }}" class="btn btn-outline-primary" title="Edit Pass">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.passes.destroy', $pass->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete Bus Pass #{{ $pass->pass_number }}? This action cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Delete Pass">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($passes->hasPages())
                <div class="p-3 border-top d-flex justify-content-end">
                    {{ $passes->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
