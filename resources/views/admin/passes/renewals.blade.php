@extends('layouts.admin')

@section('title', 'Pass Renewal Requests - Admin Panel')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-navy mb-1"><i class="bi bi-arrow-repeat text-primary me-2"></i> Pass Renewal Requests</h3>
        <p class="text-muted small mb-0">Review renewal submissions from commuters wishing to extend their transit validity.</p>
    </div>
    <a href="{{ route('admin.passes.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back to All Passes
    </a>
</div>

<div class="card card-custom">
    <div class="card-body p-0">
        @if($renewals->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                <h5>No renewal requests found</h5>
                <p class="small mb-0">When commuters request pass extensions, they will appear here for administrative approval.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Pass Number</th>
                            <th>Applicant</th>
                            <th>Requested Route</th>
                            <th>Requested Category</th>
                            <th>Requested Start Date</th>
                            <th>Submitted Date</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($renewals as $renewal)
                            <tr>
                                <td>
                                    @if($renewal->busPass)
                                        <a href="{{ route('admin.passes.show', $renewal->busPass->id) }}" class="fw-bold text-decoration-none font-monospace">
                                            {{ $renewal->busPass->pass_number }}
                                        </a>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold">
                                        {{ $renewal->busPass && $renewal->busPass->application ? $renewal->busPass->application->full_name : 'N/A' }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $renewal->busPass && $renewal->busPass->application ? $renewal->busPass->application->phone : '' }}
                                    </small>
                                </td>
                                <td>{{ $renewal->requestedRoute ? $renewal->requestedRoute->route_name : 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $renewal->requestedPassType ? $renewal->requestedPassType->name : 'N/A' }}
                                    </span>
                                </td>
                                <td>
                                    {{ $renewal->requested_valid_from ? \Carbon\Carbon::parse($renewal->requested_valid_from)->format('d M Y') : 'Immediate' }}
                                </td>
                                <td>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($renewal->created_at)->format('d M Y, h:i A') }}</small>
                                </td>
                                <td>
                                    <span class="badge-status badge-{{ $renewal->status }}">
                                        {{ $renewal->status }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    @if($renewal->isPending())
                                        <div class="btn-group btn-group-sm">
                                            <form action="{{ route('admin.passes.renewals.approve', $renewal->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Approve renewal and extend pass validity?');">
                                                @csrf
                                                <button type="submit" class="btn btn-success" title="Approve Renewal">
                                                    <i class="bi bi-check-lg"></i> Approve
                                                </button>
                                            </form>
                                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectRenewalModal{{ $renewal->id }}" title="Reject Renewal">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </div>

                                        <!-- Reject Modal -->
                                        <div class="modal fade text-start" id="rejectRenewalModal{{ $renewal->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form action="{{ route('admin.passes.renewals.reject', $renewal->id) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-header bg-danger text-white">
                                                            <h5 class="modal-title fw-bold">Reject Renewal Request</h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label for="reject_reason_{{ $renewal->id }}" class="form-label fw-semibold">Rejection Explanation <span class="text-danger">*</span></label>
                                                                <textarea name="rejection_reason" id="reject_reason_{{ $renewal->id }}" rows="3" class="form-control" required placeholder="Explain why renewal cannot be approved..."></textarea>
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
                                    @else
                                        <span class="small text-muted">Processed</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($renewals->hasPages())
                <div class="p-3 border-top d-flex justify-content-end">
                    {{ $renewals->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
