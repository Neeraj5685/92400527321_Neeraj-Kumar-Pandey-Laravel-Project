@extends('layouts.admin')

@section('title', 'Manage Bus Routes - Admin Panel')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-navy mb-1"><i class="bi bi-signpost-split text-primary me-2"></i> Manage Bus Routes</h3>
        <p class="text-muted small mb-0">Configure transit corridors from Marwadi University, destinations, and one-day route fares.</p>
    </div>
    <a href="{{ route('admin.routes.create') }}" class="btn btn-primary shadow-sm btn-sm mt-3 mt-md-0">
        <i class="bi bi-plus-circle me-1"></i> Add New Route
    </a>
</div>

<!-- Campus Origin Rule Banner -->
<div class="alert alert-info border-0 shadow-sm d-flex align-items-center mb-4">
    <i class="bi bi-info-circle-fill fs-3 me-3 text-primary"></i>
    <div>
        <strong class="text-dark">Campus Transit Rule:</strong>
        <span class="text-muted">Route 1 (Marwadi University ➔ Ratanpar) is a <strong>fixed, non-deletable route</strong>. All other routes originate strictly from Marwadi University with customizable destinations and one-day fares.</span>
    </div>
</div>

<!-- Search Card -->
<div class="card card-custom p-3 mb-4">
    <form method="GET" action="{{ route('admin.routes.index') }}" class="row g-2 align-items-center">
        <div class="col-md-9">
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Search route name, destination..." value="{{ $search }}">
            </div>
        </div>
        <div class="col-md-3 d-flex gap-1">
            <button type="submit" class="btn btn-primary flex-fill">Filter</button>
            @if($search)
                <a href="{{ route('admin.routes.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>
</div>

<!-- Routes Table -->
<div class="card card-custom">
    <div class="card-body p-0">
        @if($routes->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="bi bi-signpost fs-1 d-block mb-2"></i>
                <h5>No bus routes found</h5>
                <a href="{{ route('admin.routes.create') }}" class="btn btn-primary btn-sm mt-2">
                    <i class="bi bi-plus-circle me-1"></i> Add New Route
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Route Name</th>
                            <th>Origin (Fixed)</th>
                            <th>Destination</th>
                            <th>One-Day Fare</th>
                            <th>Applications</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($routes as $route)
                            <tr class="{{ ($route->id == 1 || $route->is_fixed) ? 'table-light' : '' }}">
                                <td>
                                    <span class="fw-bold">{{ $route->id }}</span>
                                    @if($route->id == 1 || $route->is_fixed)
                                        <span class="badge bg-warning text-dark ms-1" style="font-size: 0.7rem;">Fixed</span>
                                    @endif
                                </td>
                                <td class="fw-bold text-navy">{{ $route->route_name }}</td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary border">
                                        <i class="bi bi-building me-1"></i> {{ $route->source }}
                                    </span>
                                </td>
                                <td class="fw-semibold text-dark">{{ $route->destination }}</td>
                                <td class="fw-bold text-primary">₹{{ number_format($route->fare, 2) }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $route->applications_count }} passes</span>
                                </td>
                                <td>
                                    @if($route->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.routes.edit', $route->id) }}" class="btn btn-outline-primary" title="Edit Destination/Fare">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>

                                        @if($route->id == 1 || $route->is_fixed)
                                            <button type="button" class="btn btn-outline-secondary" disabled title="Route 1 is fixed and cannot be deleted">
                                                <i class="bi bi-lock-fill"></i>
                                            </button>
                                        @else
                                            <form action="{{ route('admin.routes.destroy', $route->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete route \'{{ $route->route_name }}\'?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Delete Route">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($routes->hasPages())
                <div class="p-3 border-top d-flex justify-content-end">
                    {{ $routes->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
