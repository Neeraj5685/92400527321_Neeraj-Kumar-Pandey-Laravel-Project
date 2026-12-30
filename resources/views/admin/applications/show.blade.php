@extends('layouts.admin')

@section('title', 'Application Details #' . $application->application_number . ' - Admin Panel')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h3 class="fw-bold text-navy mb-0">Application #{{ $application->application_number }}</h3>
            <span class="badge-status badge-{{ $application->status }}">
                {{ ucfirst($application->status) }}
            </span>
            <span class="badge bg-secondary text-uppercase px-2 py-1">
                {{ ucfirst($application->user_category ?: 'student') }}
            </span>
        </div>
        <small class="text-muted">Applied on {{ \Carbon\Carbon::parse($application->applied_at)->format('F d, Y \a\t h:i A') }}</small>
    </div>

    <div class="d-flex gap-2 mt-3 mt-md-0">
        @if($application->isApproved() && $application->busPass)
            <a href="{{ route('admin.passes.show', $application->busPass->id) }}" class="btn btn-success btn-sm shadow-sm">
                <i class="bi bi-qr-code me-1"></i> View Generated Bus Pass
            </a>
        @endif
        <a href="{{ route('admin.applications.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Applications
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Application Details & Verification Actions -->
    <div class="col-lg-8">
        <!-- Review Action Panel if Pending -->
        @if($application->isPending())
            <div class="card card-custom p-4 mb-4 border-warning border-2 shadow-sm">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h5 class="fw-bold text-navy mb-0">
                        <i class="bi bi-shield-check text-warning me-2"></i> Administrative Verification & Approval
                    </h5>
                    <span class="badge bg-warning text-dark px-2 py-1">Awaiting Review</span>
                </div>
                <p class="small text-muted mb-4">
                    Inspect the uploaded identity proof and institutional ID card below. You can approve to generate an active digital bus pass or reject with an optional reason.
                </p>

                <div class="row g-3">
                    <div class="col-md-6">
                        <form action="{{ route('admin.applications.approve', $application->id) }}" method="POST">
                            @csrf
                            <div class="p-3 bg-light rounded-3 border mb-3">
                                <label for="valid_from" class="form-label fw-semibold small">Pass Start Validity Date</label>
                                <input type="date" name="valid_from" id="valid_from" class="form-control form-control-sm" value="{{ old('valid_from', $application->valid_from ? $application->valid_from->format('Y-m-d') : date('Y-m-d')) }}">
                                <div class="form-text small" style="font-size: 0.75rem;">Duration: {{ $application->duration_days ?: 30 }} days from this start date.</div>
                            </div>
                            <button type="submit" class="btn btn-success w-100 fw-semibold shadow-sm">
                                <i class="bi bi-check-circle-fill me-1"></i> Approve & Generate Pass
                            </button>
                        </form>
                    </div>

                    <div class="col-md-6">
                        <form action="{{ route('admin.applications.reject', $application->id) }}" method="POST">
                            @csrf
                            <div class="p-3 bg-light rounded-3 border mb-3">
                                <label for="rejection_reason" class="form-label fw-semibold small">Rejection Reason (Optional)</label>
                                <textarea name="rejection_reason" id="rejection_reason" rows="2" class="form-control form-control-sm" placeholder="Leave empty for default note or enter specific reason..."></textarea>
                                <div class="form-text small" style="font-size: 0.75rem;">Optional reason recorded for applicant.</div>
                            </div>
                            <button type="submit" class="btn btn-danger w-100 fw-semibold shadow-sm">
                                <i class="bi bi-x-circle-fill me-1"></i> Reject Application
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @elseif($application->isRejected())
            <div class="alert alert-danger shadow-sm border-0 mb-4 p-4">
                <h5 class="fw-bold mb-1"><i class="bi bi-x-circle-fill me-2"></i> Application Rejected</h5>
                <p class="mb-2"><strong>Reason recorded:</strong></p>
                <div class="p-3 bg-white rounded border text-dark">{{ $application->rejection_reason }}</div>
                <small class="text-muted mt-2 d-block">
                    Reviewed by {{ $application->reviewer ? $application->reviewer->name : 'Administrator' }} on {{ \Carbon\Carbon::parse($application->reviewed_at)->format('d M Y, h:i A') }}
                </small>
            </div>
        @elseif($application->isApproved())
            <div class="alert alert-success shadow-sm border-0 mb-4 p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="fw-bold text-success mb-1"><i class="bi bi-check-circle-fill me-2"></i> Application Approved & Active</h5>
                        <p class="small text-muted mb-0">
                            Approved by {{ $application->reviewer ? $application->reviewer->name : 'Administrator' }} on {{ \Carbon\Carbon::parse($application->reviewed_at)->format('d M Y, h:i A') }}
                        </p>
                    </div>
                    @if($application->busPass)
                        <span class="badge bg-success fs-6">Pass #{{ $application->busPass->pass_number }}</span>
                    @endif
                </div>
            </div>
        @endif

        <!-- Pricing & Route Verification Card -->
        <div class="card card-custom p-4 mb-4">
            <h5 class="fw-bold text-navy mb-3 pb-2 border-bottom">
                <i class="bi bi-currency-rupee text-primary me-2"></i> Route, Duration & Fare Calculation
            </h5>
            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <span class="text-muted small d-block">Selected Route:</span>
                    <span class="fw-bold fs-6">{{ $application->busRoute->route_name }}</span>
                    <div class="text-muted small">{{ $application->busRoute->source }} ➔ {{ $application->busRoute->destination }}</div>
                </div>
                <div class="col-sm-6">
                    <span class="text-muted small d-block">User Category:</span>
                    <span class="badge bg-primary fs-6">{{ ucfirst($application->user_category ?: 'student') }}</span>
                    <span class="text-muted small d-block mt-1">Duration: <strong>{{ $application->duration_days ?: 30 }} Days</strong></span>
                </div>
                <div class="col-sm-6">
                    <span class="text-muted small d-block">Purpose of Travel:</span>
                    <span class="fw-semibold">{{ $application->purpose }}</span>
                </div>
                <div class="col-sm-6">
                    <span class="text-muted small d-block">Validity Dates:</span>
                    @if($application->valid_from && $application->valid_until)
                        <span class="fw-bold text-dark">
                            {{ \Carbon\Carbon::parse($application->valid_from)->format('d M Y') }} &mdash; {{ \Carbon\Carbon::parse($application->valid_until)->format('d M Y') }}
                        </span>
                    @else
                        <span class="text-muted">Generated upon approval</span>
                    @endif
                </div>
            </div>

            <!-- Price Breakdown Grid -->
            <div class="p-3 bg-light rounded-3 border">
                <div class="row text-center align-items-center g-2">
                    <div class="col-6 col-md-3 border-end">
                        <span class="text-muted small d-block">One-Day Fare</span>
                        <span class="fw-bold fs-5 text-dark">₹{{ number_format($application->one_day_fare ?: $application->busRoute->fare, 2) }}</span>
                    </div>
                    <div class="col-6 col-md-3 border-end">
                        <span class="text-muted small d-block">Base Price ({{ $application->duration_days ?: 30 }}d)</span>
                        <span class="fw-bold fs-5 text-dark">₹{{ number_format($application->base_price ?: (($application->one_day_fare ?: $application->busRoute->fare) * ($application->duration_days ?: 30)), 2) }}</span>
                    </div>
                    <div class="col-6 col-md-3 border-end">
                        <span class="text-muted small d-block">Discount ({{ number_format($application->discount_percentage, 0) }}%)</span>
                        <span class="fw-bold fs-5 text-success">-₹{{ number_format($application->discount_amount, 2) }}</span>
                    </div>
                    <div class="col-6 col-md-3">
                        <span class="text-muted small d-block">Final Payable Amount</span>
                        <span class="fw-bolder fs-4 text-primary">₹{{ number_format($application->final_amount ?: $application->base_price, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Personal Dossier -->
        <div class="card card-custom p-4 mb-4">
            <h5 class="fw-bold text-navy mb-3 pb-2 border-bottom">
                <i class="bi bi-person text-primary me-2"></i> Applicant Identity Record
            </h5>
            <div class="row g-3">
                <div class="col-sm-6">
                    <span class="text-muted small d-block">Applicant Full Name:</span>
                    <span class="fw-bold fs-6">{{ $application->full_name }}</span>
                </div>
                <div class="col-sm-6">
                    <span class="text-muted small d-block">User Type / Role:</span>
                    <span class="badge bg-secondary">{{ ucfirst($application->user_category ?: 'student') }}</span>
                    @if($application->user)
                        <span class="text-muted small">({{ $application->user->email }})</span>
                    @endif
                </div>
                <div class="col-sm-6">
                    <span class="text-muted small d-block">Mobile Phone:</span>
                    <span>{{ $application->phone }}</span>
                </div>
                <div class="col-sm-6">
                    <span class="text-muted small d-block">DOB & Gender:</span>
                    <span>
                        {{ $application->date_of_birth ? \Carbon\Carbon::parse($application->date_of_birth)->format('d M Y') : 'N/A' }}
                        @if($application->gender) ({{ $application->gender }}) @endif
                    </span>
                </div>
                <div class="col-12">
                    <span class="text-muted small d-block">Residential Address:</span>
                    <span>{{ $application->address }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Photograph & Uploaded Verification Documents -->
    <div class="col-lg-4">
        <!-- Profile Photo -->
        <div class="card card-custom p-4 mb-4 text-center">
            <h6 class="fw-bold text-navy mb-3">Applicant Profile Photo</h6>
            <div class="pass-photo-box mx-auto mb-3 shadow-sm">
                <img src="{{ $application->photograph_url }}" alt="Applicant Photograph">
            </div>
            <span class="small text-muted d-block">Printed on authorized bus pass badge</span>
        </div>

        <!-- Document 1: Government Identity Proof -->
        <div class="card card-custom p-4 mb-4 text-center">
            <h6 class="fw-bold text-navy mb-2">Government Identity Proof</h6>
            <span class="small text-muted d-block mb-3">Aadhaar card / Voter ID / Govt Document</span>
            @if($application->effective_identity_proof_path && \Illuminate\Support\Facades\Storage::exists($application->effective_identity_proof_path))
                <div class="p-3 bg-light rounded border mb-3">
                    <i class="bi bi-file-earmark-pdf-fill fs-2 text-danger d-block mb-1"></i>
                    <span class="small fw-semibold text-truncate d-block">Government_Identity_Proof</span>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('documents.show', ['id' => $application->id, 'type' => 'identity-proof']) }}" target="_blank" class="btn btn-outline-primary btn-sm flex-fill">
                        <i class="bi bi-box-arrow-up-right me-1"></i> View Securely
                    </a>
                    <a href="{{ route('documents.download', ['id' => $application->id, 'type' => 'identity-proof']) }}" class="btn btn-primary btn-sm flex-fill">
                        <i class="bi bi-download me-1"></i> Download
                    </a>
                </div>
            @elseif($application->effective_identity_proof_path)
                <div class="alert alert-light border text-muted small py-2 mb-0">
                    <i class="bi bi-exclamation-circle me-1"></i> Document record exists, but the file is missing in storage.
                </div>
            @else
                <div class="text-muted small py-3">No identity proof uploaded.</div>
            @endif
        </div>

        <!-- Document 2: College Student ID or Faculty Employee ID -->
        <div class="card card-custom p-4 mb-4 text-center">
            <h6 class="fw-bold text-navy mb-2">
                {{ strtolower($application->user_category) === 'faculty' ? 'Faculty Employee ID Card' : 'College Student ID Card' }}
            </h6>
            <span class="small text-muted d-block mb-3">Marwadi University institutional credential</span>
            @if($application->id_card_path && \Illuminate\Support\Facades\Storage::exists($application->id_card_path))
                <div class="p-3 bg-light rounded border mb-3">
                    <i class="bi bi-card-heading fs-2 text-primary d-block mb-1"></i>
                    <span class="small fw-semibold text-truncate d-block">Institutional_ID_Card</span>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('documents.show', ['id' => $application->id, 'type' => 'id-card']) }}" target="_blank" class="btn btn-outline-primary btn-sm flex-fill">
                        <i class="bi bi-box-arrow-up-right me-1"></i> View Securely
                    </a>
                    <a href="{{ route('documents.download', ['id' => $application->id, 'type' => 'id-card']) }}" class="btn btn-primary btn-sm flex-fill">
                        <i class="bi bi-download me-1"></i> Download
                    </a>
                </div>
            @elseif($application->id_card_path)
                <div class="alert alert-light border text-muted small py-2 mb-0">
                    <i class="bi bi-exclamation-circle me-1"></i> ID card record exists, but the file is missing in storage.
                </div>
            @else
                <div class="text-muted small py-3">No institutional ID card uploaded.</div>
            @endif
        </div>

        <!-- Delete Action -->
        <div class="card card-custom p-3 bg-light border">
            <form action="{{ route('admin.applications.destroy', $application->id) }}" method="POST" onsubmit="return confirm('Permanently delete application record #{{ $application->application_number }}?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                    <i class="bi bi-trash me-1"></i> Delete Application Record
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
