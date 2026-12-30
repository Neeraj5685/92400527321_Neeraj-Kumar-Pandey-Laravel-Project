@extends('layouts.admin')

@section('title', 'Edit Bus Route - Admin Panel')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-navy mb-1"><i class="bi bi-pencil text-primary me-2"></i> Edit Bus Route</h3>
                <p class="text-muted small mb-0">Update destination terminal, one-day fare, or route status.</p>
            </div>
            <a href="{{ route('admin.routes.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Back to Routes
            </a>
        </div>

        <div class="card card-custom shadow-sm border-0">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('admin.routes.update', $route->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @if($route->id == 1 || $route->is_fixed)
                        <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center mb-4">
                            <i class="bi bi-pin-angle-fill fs-3 me-3 text-warning"></i>
                            <div>
                                <strong class="d-block text-dark">Fixed Route 1 Rule:</strong>
                                <small class="text-muted">This is Route 1. The starting point is strictly locked to <strong>Marwadi University</strong> and cannot be deleted or changed. You can manage the destination and one-day fare.</small>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-primary border-0 shadow-sm d-flex align-items-center mb-4">
                            <i class="bi bi-geo-alt-fill fs-3 me-3 text-primary"></i>
                            <div>
                                <strong class="d-block text-dark">Campus Origin Rule:</strong>
                                <small class="text-muted">All bus routes originate from <strong>Marwadi University</strong> campus.</small>
                            </div>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="route_name" class="form-label fw-semibold">Route Name / Number <span class="text-danger">*</span></label>
                        <input type="text" name="route_name" id="route_name" class="form-control @error('route_name') is-invalid @enderror" value="{{ old('route_name', $route->route_name) }}" required>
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
                            <div class="form-text small">Origin is fixed to Marwadi University.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="destination" class="form-label fw-semibold">Destination Terminal <span class="text-danger">*</span></label>
                            <input type="text" name="destination" id="destination" class="form-control @error('destination') is-invalid @enderror" value="{{ old('destination', $route->destination) }}" required>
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
                                <input type="number" step="0.01" name="fare" id="fare" class="form-control @error('fare') is-invalid @enderror" value="{{ old('fare', $route->fare) }}" required min="0">
                            </div>
                            <div class="form-text small">Daily fare used for calculating 30-day and 90-day pass pricing.</div>
                            @error('fare')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Route Status</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $route->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Route is active for pass applications</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">Route Description</label>
                        <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $route->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('admin.routes.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-5 fw-semibold shadow-sm">
                            <i class="bi bi-save me-1"></i> Update Route
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
