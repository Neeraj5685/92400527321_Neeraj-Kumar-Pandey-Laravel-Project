@extends('layouts.admin')

@section('title', 'Manage Applications - Admin Panel')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-navy mb-1"><i class="bi bi-file-earmark-text-fill text-primary me-2"></i> Manage Bus Pass Applications</h3>
        <p class="text-muted small mb-0">Review submitted applications, verify uploaded documents, approve passes, and manage rejections.</p>
    </div>
</div>

<!-- Filters Card -->
<div class="card card-custom p-3 mb-4">
    <form method="GET" action="{{ route('admin.applications.index') }}" class="row g-2 align-items-center">
        <div class="col-md-3">
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="App #, name, phone, email..." value="{{ $search }}">
            </div>
        </div>

        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">-- All Statuses --</option>
                <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending Verification</option>
                <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                <option value="expired" {{ $status === 'expired' ? 'selected' : '' }}>Expired</option>
            </select>
        </div>

        <div class="col-md-2">
            <select name="user_category" class="form-select">
                <option value="">-- User Category --</option>
                <option value="student" {{ ($userCategory ?? '') === 'student' ? 'selected' : '' }}>Student</option>
                <option value="faculty" {{ ($userCategory ?? '') === 'faculty' ? 'selected' : '' }}>Faculty</option>
            </select>
        </div>

        <div class="col-md-2">
            <select name="route_id" class="form-select">
                <option value="">-- All Routes --</option>
                @foreach($routes as $r)
                    <option value="{{ $r->id }}" {{ $routeId == $r->id ? 'selected' : '' }}>{{ $r->route_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <input type="date" name="from_date" class="form-control" value="{{ $fromDate }}" placeholder="From Date" title="Applied From Date">
        </div>

        <div class="col-md-1 d-flex gap-1">
            <button type="submit" class="btn btn-primary w-100" title="Apply Filters">
                <i class="bi bi-filter"></i>
            </button>
            @if($search || $status || $routeId || $passTypeId || $fromDate || $toDate || ($userCategory ?? ''))
                <a href="{{ route('admin.applications.index') }}" class="btn btn-outline-secondary" title="Reset Filters">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Applications Table -->
<div class="card card-custom">
    <div class="card-body p-0">
        @if($applications->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                <h5>No applications found</h5>
                <p class="small mb-0">No records match the selected filter conditions.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Application #</th>
                            <th>Applicant</th>
                            <th>User Type</th>
                            <th>Route</th>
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
                                    <a href="{{ route('admin.applications.show', $app->id) }}" class="fw-bold text-decoration-none">
                                        {{ $app->application_number }}
                                    </a>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $app->full_name }}</div>
                                    <small class="text-muted">{{ $app->phone }} &bull; {{ $app->user ? $app->user->email : '' }}</small>
                                </td>
                                <td>
                                    @if(strtolower($app->user_category) === 'faculty')
                                        <span class="badge bg-purple text-dark border"><i class="bi bi-briefcase me-1"></i> Faculty</span>
                                    @else
                                        <span class="badge bg-primary-subtle text-primary border"><i class="bi bi-mortarboard me-1"></i> Student</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $app->busRoute->route_name }}</div>
                                    <small class="text-muted">{{ $app->busRoute->source }} ➔ {{ $app->busRoute->destination }}</small>
                                </td>
                                <td>
                                    <div class="fw-bold text-navy">₹{{ number_format($app->final_amount ?: $app->base_price, 2) }}</div>
                                    <small class="text-muted">{{ $app->duration_days ?: 30 }} Days ({{ number_format($app->discount_percentage, 0) }}% off)</small>
                                </td>
                                <td>
                                    <small>{{ \Carbon\Carbon::parse($app->applied_at)->format('d M Y, h:i A') }}</small>
                                </td>
                                <td>
                                    <span class="badge-status badge-{{ $app->status }}">
                                        {{ ucfirst($app->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.applications.show', $app->id) }}" class="btn btn-outline-secondary" title="Verify & Review">
                                            <i class="bi bi-eye"></i> Verify
                                        </a>

                                        @if($app->isPending())
                                            <form action="{{ route('admin.applications.approve', $app->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Approve application and issue digital bus pass?');">
                                                @csrf
                                                <button type="submit" class="btn btn-success" title="Approve & Issue Pass">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>

                                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $app->id }}" title="Reject Application">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        @endif

                                        <form action="{{ route('admin.applications.destroy', $app->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Permanently delete application #{{ $app->application_number }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Delete Application">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>

                                    <!-- Rejection Modal -->
                                    <div class="modal fade text-start" id="rejectModal{{ $app->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="{{ route('admin.applications.reject', $app->id) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-header bg-danger text-white">
                                                        <h5 class="modal-title fw-bold">Reject Application #{{ $app->application_number }}</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p class="small text-muted mb-3">
                                                            You can provide an optional rejection reason. This message will be displayed to the applicant.
                                                        </p>
                                                        <div class="mb-3">
                                                            <label for="rejection_reason_{{ $app->id }}" class="form-label fw-semibold">Rejection Reason (Optional)</label>
                                                            <textarea name="rejection_reason" id="rejection_reason_{{ $app->id }}" rows="3" class="form-control" placeholder="Leave blank for standard note or explain why documents were rejected..."></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-danger btn-sm">Confirm Rejection</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($applications->hasPages())
                <div class="p-3 border-top d-flex justify-content-end">
                    {{ $applications->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
