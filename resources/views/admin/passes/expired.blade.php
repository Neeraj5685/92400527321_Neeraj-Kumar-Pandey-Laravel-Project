@extends('layouts.admin')

@section('title', 'Expired & Expiring Passes - Admin Panel')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-navy mb-1"><i class="bi bi-clock-history text-secondary me-2"></i> Pass Expiration Register</h3>
        <p class="text-muted small mb-0">Monitor lapsed passes and track passes reaching their expiration threshold in the next 7 days.</p>
    </div>
    <a href="{{ route('admin.passes.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back to All Passes
    </a>
</div>

<!-- Tabs -->
<ul class="nav nav-pills mb-4">
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'expired' ? 'active bg-secondary' : 'text-dark' }} fw-semibold" href="{{ route('admin.passes.expired', ['tab' => 'expired']) }}">
            <i class="bi bi-slash-circle me-1"></i> Expired Passes ({{ $expiredPasses->total() }})
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'upcoming' ? 'active bg-warning text-dark' : 'text-dark' }} fw-semibold" href="{{ route('admin.passes.expired', ['tab' => 'upcoming']) }}">
            <i class="bi bi-hourglass-split me-1"></i> Expiring Soon (Next 7 Days) ({{ $upcomingExpirations->total() }})
        </a>
    </li>
</ul>

@if($tab === 'expired')
    <div class="card card-custom">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold text-navy mb-0">Expired Passes Registry</h5>
        </div>
        <div class="card-body p-0">
            @if($expiredPasses->isEmpty())
                <div class="p-5 text-center text-muted">No expired passes found.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Pass Number</th>
                                <th>Commuter</th>
                                <th>Route</th>
                                <th>Pass Category</th>
                                <th>Expired On</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($expiredPasses as $pass)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.passes.show', $pass->id) }}" class="fw-bold text-decoration-none font-monospace">
                                            {{ $pass->pass_number }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $pass->application ? $pass->application->full_name : 'N/A' }}</div>
                                        <small class="text-muted">{{ $pass->application ? $pass->application->phone : '' }}</small>
                                    </td>
                                    <td>
                                        <small class="fw-semibold">{{ $pass->application && $pass->application->busRoute ? $pass->application->busRoute->route_name : 'N/A' }}</small>
                                    </td>
                                    <td>{{ $pass->application && $pass->application->passType ? $pass->application->passType->name : 'N/A' }}</td>
                                    <td>
                                        <span class="text-danger fw-semibold">{{ \Carbon\Carbon::parse($pass->valid_until)->format('d M Y') }}</span>
                                        <small class="text-muted d-block">{{ \Carbon\Carbon::parse($pass->valid_until)->diffForHumans() }}</small>
                                    </td>
                                    <td><span class="badge-status badge-expired">Expired</span></td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.passes.show', $pass->id) }}" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                        <a href="{{ route('admin.passes.edit', $pass->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i> Edit / Renew
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($expiredPasses->hasPages())
                    <div class="p-3 border-top d-flex justify-content-end">
                        {{ $expiredPasses->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
@else
    <div class="card card-custom">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold text-navy mb-0">Passes Expiring Within The Next 7 Days</h5>
        </div>
        <div class="card-body p-0">
            @if($upcomingExpirations->isEmpty())
                <div class="p-5 text-center text-muted">No passes are expiring within the next 7 days.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Pass Number</th>
                                <th>Commuter</th>
                                <th>Route</th>
                                <th>Valid Until</th>
                                <th>Remaining Time</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($upcomingExpirations as $pass)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.passes.show', $pass->id) }}" class="fw-bold text-decoration-none font-monospace">
                                            {{ $pass->pass_number }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $pass->application ? $pass->application->full_name : 'N/A' }}</div>
                                        <small class="text-muted">{{ $pass->application ? $pass->application->phone : '' }}</small>
                                    </td>
                                    <td>{{ $pass->application && $pass->application->busRoute ? $pass->application->busRoute->route_name : 'N/A' }}</td>
                                    <td class="fw-semibold text-danger">{{ \Carbon\Carbon::parse($pass->valid_until)->format('d M Y') }}</td>
                                    <td>
                                        <span class="badge bg-warning text-dark">
                                            {{ max(0, \Carbon\Carbon::today()->diffInDays($pass->valid_until, false)) }} days left
                                        </span>
                                    </td>
                                    <td><span class="badge-status badge-active">Active</span></td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.passes.show', $pass->id) }}" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                        <a href="{{ route('admin.passes.edit', $pass->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i> Extend
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($upcomingExpirations->hasPages())
                    <div class="p-3 border-top d-flex justify-content-end">
                        {{ $upcomingExpirations->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
@endif
@endsection
