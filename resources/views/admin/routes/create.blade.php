@extends('layouts.admin')

@section('title', 'Add New Bus Route - Admin Panel')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-navy mb-1"><i class="bi bi-plus-circle text-primary me-2"></i> Add New Bus Route</h3>
                <p class="text-muted small mb-0">Add a new transit destination originating strictly from Marwadi University.</p>
            </div>
            <a href="{{ route('admin.routes.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Back to Routes
            </a>
        </div>

        <div class="card card-custom shadow-sm border-0">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('admin.routes.store') }}" method="POST">
                    @csrf

                    <div class="alert alert-primary border-0 shadow-sm d-flex align-items-center mb-4">
                        <i class="bi bi-geo-alt-fill fs-3 me-3 text-primary"></i>
                        <div>
                            <strong class="d-block text-dark">Fixed Campus Origin Rule:</strong>
                            <small class="text-muted">Every university bus route must start from <strong>Marwadi University</strong>. The admin manages destination points and one-day fares.</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="route_name" class="form-label fw-semibold">Route Name / Number <span class="text-danger">*</span></label>
                        <input type="text" name="route_name" id="route_name" class="form-control @error('route_name') is-invalid @enderror" value="{{ old('route_name') }}" required placeholder="e.g. Route 2 - Madhapar Line">
                        @error('route_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="source" class="form-label fw-semibold">
                                Origin / Starting Point <span class="text-danger">*</span>
                                <span class="badge bg-secondary ms-1">Locked</span>
                            </label>
                            <input type="text" name="source" id="source" class="form-control bg-light" value="Marwadi University" readonly required>
                            <div class="form-text small">Campus origin is fixed for all routes.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="destination" class="form-label fw-semibold">Destination Terminal / Area <span class="text-danger">*</span></label>
                            <input type="text" name="destination" id="destination" class="form-control @error('destination') is-invalid @enderror" value="{{ old('destination') }}" required placeholder="e.g. Madhapar, Bedi, Ratanpar">
                            @error('destination')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="fare" class="form-label fw-semibold">One-Day Route Fare (₹) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold">₹</span>
                                <input type="number" step="0.01" name="fare" id="fare" class="form-control @error('fare') is-invalid @enderror" value="{{ old('fare', '15.00') }}" required min="0" placeholder="10.00">
                            </div>
                            <div class="form-text small">Daily fare used for calculating 30-day and 90-day pass pricing.</div>
                            @error('fare')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Route Status</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Route is active for pass applications</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">Route Description</label>
                        <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror" placeholder="Optional notes on route timing, intermediate stops, frequency...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('admin.routes.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-5 fw-semibold shadow-sm">
                            <i class="bi bi-save me-1"></i> Save Route
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
