@extends('layouts.admin')

@section('title', 'User Profile: ' . $user->name . ' - Admin Panel')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-navy mb-1"><i class="bi bi-person-badge text-primary me-2"></i> User: {{ $user->name }}</h3>
        <p class="text-muted small mb-0">Registered account details and transit pass application history.</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back to Users
    </a>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card card-custom p-4 text-center mb-4">
            <div class="stat-icon bg-primary text-white mx-auto mb-3">
                <i class="bi bi-person fs-2"></i>
            </div>
            <h5 class="fw-bold text-navy mb-1">{{ $user->name }}</h5>
            <p class="text-muted small mb-3">{{ $user->email }}</p>
            <div>
                @if($user->isAdmin())
                    <span class="badge bg-danger px-3 py-1">System Administrator</span>
                @else
                    <span class="badge bg-primary px-3 py-1">Transit Applicant</span>
                @endif
            </div>

            <hr class="my-3">
            <div class="text-start small">
                <div class="mb-2"><strong>Phone:</strong> {{ $user->phone ?? 'Not provided' }}</div>
                <div class="mb-2"><strong>Registered:</strong> {{ $user->created_at ? $user->created_at->format('d M Y, h:i A') : 'N/A' }}</div>
                <div><strong>Applications:</strong> {{ $user->applications->count() }} submitted</div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card card-custom">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold text-navy mb-0">Application & Pass History</h5>
            </div>
            <div class="card-body p-0">
                @if($user->applications->isEmpty())
                    <div class="p-5 text-center text-muted">This user has not submitted any applications yet.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>App #</th>
                                    <th>Route</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>Pass #</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($user->applications as $app)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.applications.show', $app->id) }}" class="fw-bold">
                                                {{ $app->application_number }}
                                            </a>
                                        </td>
                                        <td>
                                            <small class="fw-semibold">{{ $app->busRoute ? $app->busRoute->route_name : 'N/A' }}</small>
                                        </td>
                                        <td>{{ $app->passType ? $app->passType->name : 'N/A' }}</td>
                                        <td>
                                            <span class="badge-status badge-{{ $app->status }}">{{ $app->status }}</span>
                                        </td>
                                        <td>
                                            @if($app->busPass)
                                                <a href="{{ route('admin.passes.show', $app->busPass->id) }}" class="font-monospace fw-bold text-success">
                                                    {{ $app->busPass->pass_number }}
                                                </a>
                                            @else
                                                <span class="text-muted small">&mdash;</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('admin.applications.show', $app->id) }}" class="btn btn-sm btn-outline-secondary">
                                                View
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
</div>
@endsection
