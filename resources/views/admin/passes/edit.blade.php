@extends('layouts.admin')

@section('title', 'Edit Bus Pass #' . $busPass->pass_number . ' - Admin Panel')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-navy mb-1"><i class="bi bi-pencil-square text-primary me-2"></i> Edit Bus Pass #{{ $busPass->pass_number }}</h3>
                <p class="text-muted small mb-0">Modify validity period, assigned route, pass type, or change pass status.</p>
            </div>
            <a href="{{ route('admin.passes.show', $busPass->id) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Back to Pass
            </a>
        </div>

        <div class="card card-custom shadow-sm border-0">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('admin.passes.update', $busPass->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <h5 class="fw-bold text-navy mb-3 pb-2 border-bottom">1. Pass Status & Dates</h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label for="status" class="form-label fw-semibold">Pass Status <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="active" {{ old('status', $busPass->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="expired" {{ old('status', $busPass->status) === 'expired' ? 'selected' : '' }}>Expired</option>
                                <option value="revoked" {{ old('status', $busPass->status) === 'revoked' ? 'selected' : '' }}>Revoked</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="valid_from" class="form-label fw-semibold">Valid From <span class="text-danger">*</span></label>
                            <input type="date" name="valid_from" id="valid_from" class="form-control @error('valid_from') is-invalid @enderror" value="{{ old('valid_from', $busPass->valid_from->format('Y-m-d')) }}" required>
                            @error('valid_from')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="valid_until" class="form-label fw-semibold">Valid Until <span class="text-danger">*</span></label>
                            <input type="date" name="valid_until" id="valid_until" class="form-control @error('valid_until') is-invalid @enderror" value="{{ old('valid_until', $busPass->valid_until->format('Y-m-d')) }}" required>
                            @error('valid_until')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <h5 class="fw-bold text-navy mb-3 pb-2 border-bottom">2. Route & Category</h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="bus_route_id" class="form-label fw-semibold">Transit Route <span class="text-danger">*</span></label>
                            <select name="bus_route_id" id="bus_route_id" class="form-select @error('bus_route_id') is-invalid @enderror" required>
                                @foreach($routes as $route)
                                    <option value="{{ $route->id }}" {{ old('bus_route_id', $busPass->application ? $busPass->application->bus_route_id : '') == $route->id ? 'selected' : '' }}>
                                        {{ $route->route_name }} ({{ $route->source }} ➔ {{ $route->destination }})
                                    </option>
                                @endforeach
                            </select>
                            @error('bus_route_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="pass_type_id" class="form-label fw-semibold">Pass Type <span class="text-danger">*</span></label>
                            <select name="pass_type_id" id="pass_type_id" class="form-select @error('pass_type_id') is-invalid @enderror" required>
                                @foreach($passTypes as $pt)
                                    <option value="{{ $pt->id }}" {{ old('pass_type_id', $busPass->application ? $busPass->application->pass_type_id : '') == $pt->id ? 'selected' : '' }}>
                                        {{ $pt->name }} ({{ $pt->duration_days }} Days)
                                    </option>
                                @endforeach
                            </select>
                            @error('pass_type_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <h5 class="fw-bold text-navy mb-3 pb-2 border-bottom">3. Commuter Information</h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="full_name" class="form-label fw-semibold">Full Legal Name <span class="text-danger">*</span></label>
                            <input type="text" name="full_name" id="full_name" class="form-control @error('full_name') is-invalid @enderror" value="{{ old('full_name', $busPass->application ? $busPass->application->full_name : '') }}" required>
                            @error('full_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $busPass->application ? $busPass->application->phone : '') }}" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label fw-semibold">Address <span class="text-danger">*</span></label>
                            <textarea name="address" id="address" rows="2" class="form-control @error('address') is-invalid @enderror" required>{{ old('address', $busPass->application ? $busPass->application->address : '') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('admin.passes.show', $busPass->id) }}" class="btn btn-outline-secondary px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-5 fw-semibold shadow-sm">
                            <i class="bi bi-save me-1"></i> Update Bus Pass
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
