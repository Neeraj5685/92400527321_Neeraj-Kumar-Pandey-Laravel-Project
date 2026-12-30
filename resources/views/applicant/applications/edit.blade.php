@extends('layouts.app')

@section('title', 'Edit Application #' . $application->application_number . ' - Bus Pass Portal')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-navy mb-1"><i class="bi bi-pencil-square text-primary me-2"></i> Edit Application #{{ $application->application_number }}</h3>
                <p class="text-muted small mb-0">Modify pending application details before administrator approval.</p>
            </div>
            <a href="{{ route('applicant.applications.show', $application->id) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Back to Details
            </a>
        </div>

        <div class="card card-custom shadow-sm border-0">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('applicant.applications.update', $application->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    @php
                        $userCategory = strtolower(auth()->user()->user_type ?? $application->user_category ?? 'student');
                        $isStudent = ($userCategory === 'student');
                    @endphp

                    <div class="alert alert-info border-0 shadow-sm d-flex align-items-center justify-content-between mb-4">
                        <div>
                            <span class="badge bg-primary text-uppercase px-2 py-1 mb-1">
                                {{ $isStudent ? 'Student Category' : 'Faculty Category' }}
                            </span>
                            <div class="fw-semibold text-dark">
                                Applying as {{ $isStudent ? 'Marwadi University Student' : 'Marwadi University Faculty' }}
                            </div>
                            <div class="small text-muted">
                                @if($isStudent)
                                    Eligible for 20% discount on 90-day semester passes (0% on 30-day passes).
                                @else
                                    Eligible for 10% discount on 90-day semester passes (0% on 30-day passes).
                                @endif
                            </div>
                        </div>
                        <input type="hidden" id="user_category" name="user_category" value="{{ $userCategory }}">
                    </div>

                    <h5 class="fw-bold text-navy mb-3 pb-2 border-bottom">1. Route & Pass Duration</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-7">
                            <label for="bus_route_id" class="form-label fw-semibold">
                                Select Bus Route <span class="text-danger">*</span>
                                <span class="text-muted small fw-normal">(Origin from Marwadi University)</span>
                            </label>
                            <select name="bus_route_id" id="bus_route_id" class="form-select @error('bus_route_id') is-invalid @enderror" required onchange="calculatePricing()">
                                @foreach($routes as $route)
                                    <option value="{{ $route->id }}" data-fare="{{ $route->fare }}" {{ old('bus_route_id', $application->bus_route_id) == $route->id ? 'selected' : '' }}>
                                        {{ $route->route_name }} ({{ $route->source }} ➔ {{ $route->destination }}) — ₹{{ number_format($route->fare, 2) }}/day
                                    </option>
                                @endforeach
                            </select>
                            @error('bus_route_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-5">
                            <label for="pass_type_id" class="form-label fw-semibold">Pass Category & Duration <span class="text-danger">*</span></label>
                            <select name="pass_type_id" id="pass_type_id" class="form-select @error('pass_type_id') is-invalid @enderror" required onchange="calculatePricing()">
                                <option value="">-- Choose Category & Duration --</option>
                                @foreach($passTypes as $pt)
                                    <option value="{{ $pt->id }}"
                                            data-days="{{ $pt->duration_days }}"
                                            data-discount="{{ (float)$pt->discount_percentage }}"
                                            data-name="{{ $pt->name }}"
                                            {{ (old('pass_type_id', $application->pass_type_id) == $pt->id || (empty(old('pass_type_id')) && $application->duration_days == $pt->duration_days)) ? 'selected' : '' }}>
                                        {{ $pt->name }} ({{ $pt->duration_days }} Days &bull; {{ (float)$pt->discount_percentage }}% OFF)
                                    </option>
                                @endforeach
                            </select>
                            <input type="hidden" name="duration_days" id="duration_days" value="{{ old('duration_days', $application->duration_days) }}">
                            @error('pass_type_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @error('duration_days')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="valid_from" class="form-label fw-semibold">Requested Start Date <span class="text-danger">*</span></label>
                            <input type="date" name="valid_from" id="valid_from" class="form-control @error('valid_from') is-invalid @enderror" value="{{ old('valid_from', $application->valid_from ? $application->valid_from->format('Y-m-d') : date('Y-m-d')) }}" required>
                            @error('valid_from')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="purpose" class="form-label fw-semibold">Purpose of Travel <span class="text-danger">*</span></label>
                            <input type="text" name="purpose" id="purpose" class="form-control @error('purpose') is-invalid @enderror" value="{{ old('purpose', $application->purpose) }}" required>
                            @error('purpose')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Live Price Box -->
                    <div class="card bg-light border-primary border-opacity-25 rounded-3 mb-4 shadow-sm">
                        <div class="card-body p-3">
                            <div class="row g-3 text-center align-items-center">
                                <div class="col-sm-6 col-md-3 border-end">
                                    <span class="text-muted small d-block mb-1">One-Day Fare</span>
                                    <span class="fs-5 fw-bold text-dark" id="displayDailyFare">₹0.00</span>
                                </div>
                                <div class="col-sm-6 col-md-3 border-end">
                                    <span class="text-muted small d-block mb-1">Base Price (<span id="displayDaysCount">30</span> Days)</span>
                                    <span class="fs-5 fw-bold text-dark" id="displayBasePrice">₹0.00</span>
                                </div>
                                <div class="col-sm-6 col-md-3 border-end">
                                    <span class="text-muted small d-block mb-1">Discount (<span id="displayDiscountPct">0%</span>)</span>
                                    <span class="fs-5 fw-bold text-success" id="displayDiscountAmount">-₹0.00</span>
                                </div>
                                <div class="col-sm-6 col-md-3">
                                    <span class="text-muted small d-block mb-1">Final Payable Amount</span>
                                    <span class="fs-4 fw-bolder text-primary" id="displayFinalAmount">₹0.00</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h5 class="fw-bold text-navy mb-3 pb-2 border-bottom">2. Applicant Information</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="full_name" class="form-label fw-semibold">Full Legal Name <span class="text-danger">*</span></label>
                            <input type="text" name="full_name" id="full_name" class="form-control @error('full_name') is-invalid @enderror" value="{{ old('full_name', $application->full_name) }}" required>
                            @error('full_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-semibold">Contact Mobile <span class="text-danger">*</span></label>
                            <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $application->phone) }}" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="date_of_birth" class="form-label fw-semibold">Date of Birth</label>
                            <input type="date" name="date_of_birth" id="date_of_birth" class="form-control @error('date_of_birth') is-invalid @enderror" value="{{ old('date_of_birth', $application->date_of_birth ? $application->date_of_birth->format('Y-m-d') : '') }}">
                        </div>

                        <div class="col-md-6">
                            <label for="gender" class="form-label fw-semibold">Gender</label>
                            <select name="gender" id="gender" class="form-select @error('gender') is-invalid @enderror">
                                <option value="">-- Select Gender --</option>
                                <option value="Male" {{ old('gender', $application->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender', $application->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Other" {{ old('gender', $application->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label fw-semibold">Residential Address <span class="text-danger">*</span></label>
                            <textarea name="address" id="address" rows="3" class="form-control @error('address') is-invalid @enderror" required>{{ old('address', $application->address) }}</textarea>
                        </div>
                    </div>

                    <h5 class="fw-bold text-navy mb-3 pb-2 border-bottom">3. Replace Uploaded Documents (Optional)</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label for="photograph" class="form-label fw-semibold">Replace Photograph</label>
                            <input type="file" name="photograph" id="photograph" class="form-control @error('photograph') is-invalid @enderror" accept="image/jpeg,image/png,image/jpg">
                            <div class="form-text small">Leave empty to keep existing photo.</div>
                        </div>

                        <div class="col-md-4">
                            <label for="identity_proof" class="form-label fw-semibold">Replace Identity Proof</label>
                            <input type="file" name="identity_proof" id="identity_proof" class="form-control @error('identity_proof') is-invalid @enderror" accept=".pdf,image/jpeg,image/png,image/jpg">
                            <div class="form-text small">Leave empty to keep existing document.</div>
                        </div>

                        <div class="col-md-4">
                            <label for="id_card" class="form-label fw-semibold">
                                Replace {{ $isStudent ? 'College Student ID' : 'Faculty ID Card' }}
                            </label>
                            <input type="file" name="id_card" id="id_card" class="form-control @error('id_card') is-invalid @enderror" accept=".pdf,image/jpeg,image/png,image/jpg">
                            <div class="form-text small">Leave empty to keep existing ID card.</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('applicant.applications.show', $application->id) }}" class="btn btn-outline-secondary px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-5 fw-semibold shadow-sm">
                            <i class="bi bi-save me-1"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function calculatePricing() {
        const routeSelect = document.getElementById('bus_route_id');
        const passTypeSelect = document.getElementById('pass_type_id');
        const durationInput = document.getElementById('duration_days');

        const selectedRoute = routeSelect && routeSelect.selectedIndex >= 0
            ? routeSelect.options[routeSelect.selectedIndex]
            : null;
        const dailyFare = selectedRoute && selectedRoute.getAttribute('data-fare')
            ? parseFloat(selectedRoute.getAttribute('data-fare'))
            : 0;

        const selectedType = passTypeSelect && passTypeSelect.selectedIndex >= 0
            ? passTypeSelect.options[passTypeSelect.selectedIndex]
            : null;

        let durationDays = 30;
        let discountPercentage = 0;

        if (selectedType && selectedType.value) {
            durationDays = parseInt(selectedType.getAttribute('data-days') || '30', 10);
            discountPercentage = parseFloat(selectedType.getAttribute('data-discount') || '0');
        } else if (durationInput && durationInput.value) {
            durationDays = parseInt(durationInput.value, 10);
        }

        if (durationInput) {
            durationInput.value = durationDays;
        }

        const basePrice = dailyFare * durationDays;
        const discountAmount = (basePrice * discountPercentage) / 100;
        const finalAmount = Math.max(0, basePrice - discountAmount);

        document.getElementById('displayDailyFare').textContent = '₹' + dailyFare.toFixed(2);
        document.getElementById('displayDaysCount').textContent = durationDays;
        document.getElementById('displayBasePrice').textContent = '₹' + basePrice.toFixed(2);
        document.getElementById('displayDiscountPct').textContent = discountPercentage.toFixed(0) + '%';
        document.getElementById('displayDiscountAmount').textContent = '-₹' + discountAmount.toFixed(2);
        document.getElementById('displayFinalAmount').textContent = '₹' + finalAmount.toFixed(2);
    }

    document.addEventListener('DOMContentLoaded', function() {
        calculatePricing();
    });
</script>
@endsection
