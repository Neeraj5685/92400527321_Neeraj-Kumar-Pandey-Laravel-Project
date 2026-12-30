@extends('layouts.admin')

@section('title', 'Manage Pass Categories - Admin Panel')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-navy mb-1"><i class="bi bi-tags text-primary me-2"></i> Manage Pass Categories</h3>
        <p class="text-muted small mb-0">Configure pass types (Student, General, Senior Citizen, Monthly, Semester), pricing, and validity days.</p>
    </div>
    <a href="{{ route('admin.pass-types.create') }}" class="btn btn-primary shadow-sm btn-sm mt-3 mt-md-0">
        <i class="bi bi-plus-circle me-1"></i> Add New Pass Category
    </a>
</div>

<!-- Search Card -->
<div class="card card-custom p-3 mb-4">
    <form method="GET" action="{{ route('admin.pass-types.index') }}" class="row g-2 align-items-center">
        <div class="col-md-9">
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Search pass type name, description..." value="{{ $search }}">
            </div>
        </div>
        <div class="col-md-3 d-flex gap-1">
            <button type="submit" class="btn btn-primary flex-fill">Filter</button>
            @if($search)
                <a href="{{ route('admin.pass-types.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>
</div>

<!-- Pass Types Table -->
<div class="card card-custom">
    <div class="card-body p-0">
        @if($passTypes->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="bi bi-tag fs-1 d-block mb-2"></i>
                <h5>No pass categories found</h5>
                <a href="{{ route('admin.pass-types.create') }}" class="btn btn-primary btn-sm mt-2">
                    <i class="bi bi-plus-circle me-1"></i> Add Pass Category
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Category Display Name</th>
                            <th>Applicable User</th>
                            <th>Duration</th>
                            <th>Discount</th>
                            <th>Sample Price (₹10/day)</th>
                            <th>Applications</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($passTypes as $pt)
                            @php
                                $base = $pt->getBasePrice(10.00);
                                $disc = $pt->getDiscountAmount(10.00);
                                $final = $pt->getFinalPrice(10.00);
                            @endphp
                            <tr>
                                <td>{{ $pt->id }}</td>
                                <td>
                                    <div class="fw-bold text-navy">{{ $pt->name }}</div>
                                    @if($pt->description)
                                        <div class="small text-muted">{{ Str::limit($pt->description, 45) }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if($pt->isStudent())
                                        <span class="badge bg-primary"><i class="bi bi-mortarboard-fill me-1"></i> Student</span>
                                    @elseif($pt->isFaculty())
                                        <span class="badge bg-info text-dark"><i class="bi bi-person-workspace me-1"></i> Faculty</span>
                                    @else
                                        <span class="badge bg-secondary"><i class="bi bi-people-fill me-1"></i> Student & Faculty</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-clock me-1"></i> {{ $pt->duration_days }} Days
                                    </span>
                                </td>
                                <td>
                                    @if($pt->discount_percentage > 0)
                                        <span class="badge bg-success fw-bold">
                                            {{ (float)$pt->discount_percentage }}% OFF
                                        </span>
                                    @else
                                        <span class="badge bg-light text-muted border">0% (None)</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="small">
                                        <span class="text-muted text-decoration-line-through">₹{{ number_format($base, 2) }}</span>
                                        <span class="text-success ms-1">-₹{{ number_format($disc, 2) }}</span>
                                    </div>
                                    <div class="fw-bold text-primary">₹{{ number_format($final, 2) }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $pt->applications_count }} applications</span>
                                </td>
                                <td>
                                    <form action="{{ route('admin.pass-types.toggle', $pt->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @if($pt->is_active)
                                            <button type="submit" class="btn btn-sm btn-success py-0 px-2 rounded-pill" title="Click to deactivate category">
                                                <i class="bi bi-check-circle me-1"></i> Active
                                            </button>
                                        @else
                                            <button type="submit" class="btn btn-sm btn-secondary py-0 px-2 rounded-pill" title="Click to activate category">
                                                <i class="bi bi-dash-circle me-1"></i> Inactive
                                            </button>
                                        @endif
                                    </form>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.pass-types.edit', $pt->id) }}" class="btn btn-outline-primary" title="Edit Category">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        @if($pt->applications_count > 0)
                                            <button type="button" class="btn btn-outline-secondary" disabled title="Cannot delete: {{ $pt->applications_count }} application(s) linked. Deactivate instead.">
                                                <i class="bi bi-lock-fill"></i>
                                            </button>
                                        @else
                                            <form action="{{ route('admin.pass-types.destroy', $pt->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete pass category \'{{ $pt->name }}\'?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Delete Category">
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

            @if($passTypes->hasPages())
                <div class="p-3 border-top d-flex justify-content-end">
                    {{ $passTypes->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
