@extends('layouts.admin')

@section('title', 'Issue New Bus Pass - Admin Panel')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-navy mb-1"><i class="bi bi-plus-circle-fill text-primary me-2"></i> Issue New Bus Pass</h3>
                <p class="text-muted small mb-0">Manually issue an authorized bus pass directly from the admin panel.</p>
            </div>
            <a href="{{ route('admin.passes.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Back to Pass Registry
            </a>
        </div>

        <div class="card card-custom shadow-sm border-0">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('admin.passes.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Applicant Selection Type -->
                    <h5 class="fw-bold text-navy mb-3 pb-2 border-bottom">1. Applicant Details</h5>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Applicant Source <span class="text-danger">*</span></label>
                        <div class="d-flex gap-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="applicant_type" id="type_existing" value="existing" {{ old('applicant_type', 'existing') === 'existing' ? 'checked' : '' }} onchange="toggleApplicantType()">
                                <label class="form-check-label" for="type_existing">Existing Registered User</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="applicant_type" id="type_new" value="new" {{ old('applicant_type') === 'new' ? 'checked' : '' }} onchange="toggleApplicantType()">
                                <label class="form-check-label" for="type_new">Register New Applicant</label>
                            </div>
                        </div>
                    </div>

                    <!-- Existing Applicant Dropdown -->
                    <div id="existing_applicant_box" class="mb-3">
                        <label for="user_id" class="form-label fw-semibold">Select Applicant <span class="text-danger">*</span></label>
                        <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror">
                            <option value="">-- Choose Registered Applicant --</option>
                            @foreach($applicants as $appUser)
                                <option value="{{ $appUser->id }}" data-phone="{{ $appUser->phone }}" {{ old('user_id') == $appUser->id ? 'selected' : '' }}>
                                    {{ $appUser->name }} ({{ $appUser->email }}) - {{ $appUser->phone }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- New Applicant Fields -->
                    <div id="new_applicant_box" class="row g-3 mb-3" style="display: none;">
                        <div class="col-md-6">
                            <label for="new_name" class="form-label fw-semibold">Full Legal Name <span class="text-danger">*</span></label>
                            <input type="text" name="new_name" id="new_name" class="form-control @error('new_name') is-invalid @enderror" value="{{ old('new_name') }}" placeholder="e.g. John Doe">
                            @error('new_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="new_email" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="new_email" id="new_email" class="form-control @error('new_email') is-invalid @enderror" value="{{ old('new_email') }}" placeholder="john@example.com">
                            @error('new_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-semibold">Contact Mobile <span class="text-danger">*</span></label>
                            <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" required placeholder="10-digit number">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="purpose" class="form-label fw-semibold">Purpose of Travel <span class="text-danger">*</span></label>
                            <input type="text" name="purpose" id="purpose" class="form-control @error('purpose') is-invalid @enderror" value="{{ old('purpose', 'General Transit') }}" required>
                            @error('purpose')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label for="address" class="form-label fw-semibold">Residential Address <span class="text-danger">*</span></label>
                            <textarea name="address" id="address" rows="2" class="form-control @error('address') is-invalid @enderror" required placeholder="Full residential address">{{ old('address') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Transit Route & Pass Configuration -->
                    <h5 class="fw-bold text-navy mb-3 pb-2 border-bottom">2. Route & Pass Configuration</h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="bus_route_id" class="form-label fw-semibold">Assign Bus Route <span class="text-danger">*</span></label>
                            <select name="bus_route_id" id="bus_route_id" class="form-select @error('bus_route_id') is-invalid @enderror" required>
                                <option value="">-- Choose Route --</option>
                                @foreach($routes as $route)
                                    <option value="{{ $route->id }}" {{ old('bus_route_id') == $route->id ? 'selected' : '' }}>
                                        {{ $route->route_name }} ({{ $route->source }} ➔ {{ $route->destination }}) — ₹{{ number_format($route->fare, 2) }}/day
                                    </option>
                                @endforeach
                            </select>
                            @error('bus_route_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="pass_type_id" class="form-label fw-semibold">Pass Category <span class="text-danger">*</span></label>
                            <select name="pass_type_id" id="pass_type_id" class="form-select @error('pass_type_id') is-invalid @enderror" required>
                                <option value="">-- Choose Pass Type --</option>
                                @foreach($passTypes as $pt)
                                    <option value="{{ $pt->id }}" {{ old('pass_type_id') == $pt->id ? 'selected' : '' }}>
                                        {{ $pt->name }} ({{ $pt->duration_days }} Days) — ₹{{ number_format($pt->price, 2) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pass_type_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="valid_from" class="form-label fw-semibold">Validity Start Date <span class="text-danger">*</span></label>
                            <input type="date" name="valid_from" id="valid_from" class="form-control @error('valid_from') is-invalid @enderror" value="{{ old('valid_from', date('Y-m-d')) }}" required>
                            @error('valid_from')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="photograph" class="form-label fw-semibold">Applicant Photograph (Optional)</label>
                            <input type="file" name="photograph" id="photograph" class="form-control @error('photograph') is-invalid @enderror" accept="image/jpeg,image/png,image/jpg">
                            @error('photograph')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('admin.passes.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-5 fw-semibold shadow-sm">
                            <i class="bi bi-patch-check-fill me-1"></i> Issue Bus Pass Now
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
    function toggleApplicantType() {
        const isNew = document.getElementById('type_new').checked;
        document.getElementById('existing_applicant_box').style.display = isNew ? 'none' : 'block';
        document.getElementById('new_applicant_box').style.display = isNew ? 'flex' : 'none';
    }

    // Auto fill phone when existing applicant is selected
    document.getElementById('user_id').addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        const phone = opt.getAttribute('data-phone');
        if (phone) {
            document.getElementById('phone').value = phone;
        }
    });

    toggleApplicantType();
</script>
@endsection
