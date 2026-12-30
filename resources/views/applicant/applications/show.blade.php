@extends('layouts.app')

@section('title', 'Application #' . $application->application_number . ' - Bus Pass Portal')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <!-- Top Action Bar -->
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
                <small class="text-muted">Submitted on {{ \Carbon\Carbon::parse($application->applied_at)->format('F d, Y \a\t h:i A') }}</small>
            </div>

            <div class="d-flex gap-2 mt-3 mt-md-0">
                <a href="{{ route('applicant.applications.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Back to List
                </a>

                @if($application->isPending())
                    <a href="{{ route('applicant.applications.edit', $application->id) }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-pencil me-1"></i> Edit Application
                    </a>
                    <form action="{{ route('applicant.applications.destroy', $application->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to cancel and delete this application?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-trash me-1"></i> Cancel Application
                        </button>
                    </form>
                @endif

                @if($application->isApproved() && $application->busPass)
                    <a href="{{ route('applicant.passes.show', $application->busPass->id) }}" class="btn btn-success btn-sm shadow-sm">
                        <i class="bi bi-qr-code me-1"></i> View Digital Bus Pass
                    </a>
                @endif
            </div>
        </div>

        <!-- Rejection Notice if applicable -->
        @if($application->isRejected())
            <div class="alert alert-danger shadow-sm border-0 mb-4 p-4">
                <div class="d-flex">
                    <i class="bi bi-x-circle-fill fs-2 me-3 text-danger"></i>
                    <div>
                        <h5 class="fw-bold text-danger mb-1">Application Was Rejected</h5>
                        <p class="mb-2"><strong>Reason given by administrator:</strong></p>
                        <div class="p-3 bg-white rounded border text-dark">{{ $application->rejection_reason }}</div>
                        <p class="small text-muted mt-2 mb-0">You may submit a fresh application addressing the reason above.</p>
                    </div>
                </div>
            </div>
        @endif

        <div class="row g-4">
            <!-- Left Column: Details -->
            <div class="col-md-8">
                <!-- Transit Route & Fare Details -->
                <div class="card card-custom p-4 mb-4">
                    <h5 class="fw-bold text-navy mb-3 pb-2 border-bottom">
                        <i class="bi bi-bus-front text-primary me-2"></i> Pass & Route Details
                    </h5>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Transit Route:</span>
                            <span class="fw-bold">{{ $application->busRoute->route_name }}</span>
                            <div class="text-muted small">{{ $application->busRoute->source }} ➔ {{ $application->busRoute->destination }}</div>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Pass Duration & Fare:</span>
                            <span class="badge bg-primary fs-6">{{ $application->duration_days ?: 30 }} Days</span>
                            <div class="small text-muted mt-1">One-day fare: ₹{{ number_format($application->one_day_fare ?: $application->busRoute->fare, 2) }}</div>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Purpose of Travel:</span>
                            <span class="fw-semibold">{{ $application->purpose }}</span>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Validity Period:</span>
                            @if($application->valid_from && $application->valid_until)
                                <span class="fw-bold text-dark">
                                    {{ \Carbon\Carbon::parse($application->valid_from)->format('d M Y') }} &mdash; {{ \Carbon\Carbon::parse($application->valid_until)->format('d M Y') }}
                                </span>
                            @else
                                <span class="text-muted fst-italic">Assigned upon administrative approval</span>
                            @endif
                        </div>
                    </div>

                    <!-- Pricing Calculation Summary -->
                    <div class="p-3 bg-light rounded border mt-3">
                        <div class="row text-center align-items-center g-2">
                            <div class="col-3 border-end">
                                <span class="text-muted small d-block">Base Price</span>
                                <span class="fw-bold text-dark">₹{{ number_format($application->base_price ?: ($application->one_day_fare * ($application->duration_days ?: 30)), 2) }}</span>
                            </div>
                            <div class="col-3 border-end">
                                <span class="text-muted small d-block">Discount %</span>
                                <span class="fw-bold text-success">{{ number_format($application->discount_percentage, 0) }}%</span>
                            </div>
                            <div class="col-3 border-end">
                                <span class="text-muted small d-block">Discount Amount</span>
                                <span class="fw-bold text-success">-₹{{ number_format($application->discount_amount, 2) }}</span>
                            </div>
                            <div class="col-3">
                                <span class="text-muted small d-block">Final Payable</span>
                                <span class="fw-bold fs-5 text-primary">₹{{ number_format($application->final_amount ?: $application->base_price, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Applicant Personal Details -->
                <div class="card card-custom p-4 mb-4">
                    <h5 class="fw-bold text-navy mb-3 pb-2 border-bottom">
                        <i class="bi bi-person text-primary me-2"></i> Personal Information
                    </h5>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Applicant Full Name:</span>
                            <span class="fw-semibold">{{ $application->full_name }}</span>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted small d-block">User Category:</span>
                            <span class="badge bg-secondary">{{ ucfirst($application->user_category ?: 'student') }}</span>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Registered Email:</span>
                            <span>{{ $application->user->email }}</span>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Contact Phone:</span>
                            <span>{{ $application->phone }}</span>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Date of Birth & Gender:</span>
                            <span>
                                {{ $application->date_of_birth ? \Carbon\Carbon::parse($application->date_of_birth)->format('d M Y') : 'Not specified' }}
                                @if($application->gender) ({{ $application->gender }}) @endif
                            </span>
                        </div>
                        <div class="col-12">
                            <span class="text-muted small d-block">Residential Address:</span>
                            <span>{{ $application->address }}</span>
                        </div>
                    </div>
                </div>

                <!-- Review / Audit Information -->
                @if($application->reviewed_at)
                    <div class="card card-custom p-4 bg-light border">
                        <h6 class="fw-bold text-navy mb-2"><i class="bi bi-shield-check me-2 text-success"></i> Review Information</h6>
                        <p class="small text-muted mb-0">
                            Reviewed on {{ \Carbon\Carbon::parse($application->reviewed_at)->format('F d, Y \a\t h:i A') }}
                            @if($application->reviewer)
                                by Administrator ({{ $application->reviewer->name }}).
                            @endif
                        </p>
                    </div>
                @endif
            </div>

            <!-- Right Column: Photo & Verification Documents -->
            <div class="col-md-4">
                <div class="card card-custom p-4 mb-4 text-center">
                    <h6 class="fw-bold text-navy mb-3">Applicant Photograph</h6>
                    <div class="pass-photo-box mx-auto mb-3 shadow-sm">
                        <img src="{{ $application->photograph_url }}" alt="Applicant Photograph">
                    </div>
                    <small class="text-muted d-block">Used for digital bus pass generation</small>
                </div>

                <!-- Identity Proof Document -->
                <div class="card card-custom p-4 mb-4 text-center">
                    <h6 class="fw-bold text-navy mb-2">Government Identity Proof</h6>
                    @if($application->effective_identity_proof_path && \Illuminate\Support\Facades\Storage::exists($application->effective_identity_proof_path))
                        <div class="p-3 bg-light rounded border mb-3">
                            <i class="bi bi-file-earmark-pdf-fill fs-2 text-danger d-block mb-1"></i>
                            <span class="small fw-semibold text-truncate d-block">Identity_Proof</span>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('documents.show', ['id' => $application->id, 'type' => 'identity-proof']) }}" target="_blank" class="btn btn-outline-primary btn-sm flex-fill">
                                <i class="bi bi-box-arrow-up-right me-1"></i> View
                            </a>
                            <a href="{{ route('documents.download', ['id' => $application->id, 'type' => 'identity-proof']) }}" class="btn btn-primary btn-sm flex-fill">
                                <i class="bi bi-download me-1"></i> Download
                            </a>
                        </div>
                    @elseif($application->effective_identity_proof_path)
                        <div class="alert alert-light border text-muted small py-2 mb-0">
                            <i class="bi bi-exclamation-circle me-1"></i> File is missing in local storage.
                        </div>
                    @else
                        <div class="text-muted small py-3">No identity proof document uploaded.</div>
                    @endif
                </div>

                <!-- College / Faculty ID Card -->
                <div class="card card-custom p-4 text-center">
                    <h6 class="fw-bold text-navy mb-2">
                        {{ strtolower($application->user_category) === 'faculty' ? 'Faculty ID Card' : 'College Student ID' }}
                    </h6>
                    @if($application->id_card_path && \Illuminate\Support\Facades\Storage::exists($application->id_card_path))
                        <div class="p-3 bg-light rounded border mb-3">
                            <i class="bi bi-card-heading fs-2 text-primary d-block mb-1"></i>
                            <span class="small fw-semibold text-truncate d-block">Institutional_ID_Card</span>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('documents.show', ['id' => $application->id, 'type' => 'id-card']) }}" target="_blank" class="btn btn-outline-primary btn-sm flex-fill">
                                <i class="bi bi-box-arrow-up-right me-1"></i> View
                            </a>
                            <a href="{{ route('documents.download', ['id' => $application->id, 'type' => 'id-card']) }}" class="btn btn-primary btn-sm flex-fill">
                                <i class="bi bi-download me-1"></i> Download
                            </a>
                        </div>
                    @elseif($application->id_card_path)
                        <div class="alert alert-light border text-muted small py-2 mb-0">
                            <i class="bi bi-exclamation-circle me-1"></i> ID card file is missing in local storage.
                        </div>
                    @else
                        <div class="text-muted small py-3">No institutional ID card uploaded.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
