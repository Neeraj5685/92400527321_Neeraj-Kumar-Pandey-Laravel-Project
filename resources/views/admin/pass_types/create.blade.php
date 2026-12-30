@extends('layouts.admin')

@section('title', 'Add Pass Category - Admin Panel')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-navy mb-1"><i class="bi bi-plus-circle text-primary me-2"></i> Add Pass Category</h3>
                <p class="text-muted small mb-0">Create a new pass plan (e.g. Student Semester, General Monthly, Senior Citizen).</p>
            </div>
            <a href="{{ route('admin.pass-types.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Back to Pass Types
            </a>
        </div>

        <div class="card card-custom shadow-sm border-0">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('admin.pass-types.store') }}" method="POST">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label for="name" class="form-label fw-semibold">Category Display Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="e.g. Student Monthly Pass, Faculty Quarterly Pass, Daily Pass">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-5">
                            <label for="user_type" class="form-label fw-semibold">Applicable User Category <span class="text-danger">*</span></label>
                            <select name="user_type" id="user_type" class="form-select @error('user_type') is-invalid @enderror" required onchange="updatePreview()">
                                <option value="student" {{ old('user_type') == 'student' ? 'selected' : '' }}>Student Only</option>
                                <option value="faculty" {{ old('user_type') == 'faculty' ? 'selected' : '' }}>Faculty Only</option>
                                <option value="both" {{ old('user_type', 'both') == 'both' ? 'selected' : '' }}>Both (Student & Faculty)</option>
                            </select>
                            @error('user_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="duration_days" class="form-label fw-semibold">Pass Duration (Days) <span class="text-danger">*</span></label>
                            <input type="number" name="duration_days" id="duration_days" class="form-control @error('duration_days') is-invalid @enderror" value="{{ old('duration_days', '30') }}" required min="1" max="365" oninput="updatePreview()">
                            <div class="form-text small">Any positive days: 1, 7, 15, 30, 60, 90, 180, 365</div>
                            @error('duration_days')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="discount_percentage" class="form-label fw-semibold">Discount Percentage (%) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" step="0.01" name="discount_percentage" id="discount_percentage" class="form-control @error('discount_percentage') is-invalid @enderror" value="{{ old('discount_percentage', '0.00') }}" required min="0" max="100" oninput="updatePreview()">
                                <span class="input-group-text bg-light fw-bold">%</span>
                            </div>
                            <div class="form-text small">Enter 0 to 100 (e.g. 0, 10, 20, 30, 50)</div>
                            @error('discount_percentage')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="price" class="form-label fw-semibold">Reference Final Price (₹)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold">₹</span>
                                <input type="number" step="0.01" name="price" id="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', '300.00') }}" min="0">
                            </div>
                            <div class="form-text small">Auto-calculated or custom</div>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Live Calculation Preview Card -->
                    <div class="card bg-light border-primary border-opacity-25 rounded-3 mb-4 p-3 shadow-sm">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold mb-0 text-navy"><i class="bi bi-calculator text-primary me-2"></i> Automatic Price Calculation Preview</h6>
                            <span class="badge bg-secondary" id="previewUserType">Both</span>
                        </div>
                        <div class="row g-2 text-center small">
                            <div class="col-4 border-end">
                                <span class="text-muted d-block">Base Price (₹10 &times; <span id="previewDays">30</span>d)</span>
                                <span class="fw-bold text-dark fs-6" id="previewBase">₹300.00</span>
                            </div>
                            <div class="col-4 border-end">
                                <span class="text-muted d-block">Discount (<span id="previewPct">0%</span>)</span>
                                <span class="fw-bold text-success fs-6" id="previewDiscount">-₹0.00</span>
                            </div>
                            <div class="col-4">
                                <span class="text-muted d-block">Final Payable Price</span>
                                <span class="fw-bold text-primary fs-6" id="previewFinal">₹300.00</span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category Status</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active for commuter applications</label>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">Description / Eligibility Terms</label>
                        <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror" placeholder="Describe who can apply and any special conditions...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('admin.pass-types.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-5 fw-semibold shadow-sm">
                            <i class="bi bi-save me-1"></i> Save Pass Category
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
    function updatePreview() {
        const daysInput = document.getElementById('duration_days');
        const discInput = document.getElementById('discount_percentage');
        const userTypeSelect = document.getElementById('user_type');
        const priceInput = document.getElementById('price');

        const days = Math.max(1, parseInt(daysInput.value || '1', 10));
        const disc = Math.min(100, Math.max(0, parseFloat(discInput.value || '0')));
        const base = 10.00 * days;
        const discAmt = (base * disc) / 100;
        const finalPrice = Math.max(0, base - discAmt);

        document.getElementById('previewDays').textContent = days;
        document.getElementById('previewBase').textContent = '₹' + base.toFixed(2);
        document.getElementById('previewPct').textContent = disc.toFixed(0) + '%';
        document.getElementById('previewDiscount').textContent = '-₹' + discAmt.toFixed(2);
        document.getElementById('previewFinal').textContent = '₹' + finalPrice.toFixed(2);

        if (userTypeSelect) {
            const ut = userTypeSelect.value;
            document.getElementById('previewUserType').textContent = ut === 'both' ? 'Both (Student & Faculty)' : (ut.charAt(0).toUpperCase() + ut.slice(1));
        }

        // Auto-fill price field if untouched or matches previous auto-calculation
        if (priceInput && (!priceInput.dataset.userEdited || priceInput.dataset.userEdited === 'false')) {
            priceInput.value = finalPrice.toFixed(2);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const priceInput = document.getElementById('price');
        if (priceInput) {
            priceInput.addEventListener('input', function() {
                priceInput.dataset.userEdited = 'true';
            });
        }
        updatePreview();
    });
</script>
