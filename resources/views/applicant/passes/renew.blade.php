@extends('layouts.app')

@section('title', 'Renew Bus Pass #' . $busPass->pass_number)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-navy mb-1"><i class="bi bi-arrow-repeat text-warning me-2"></i> Renew Bus Pass</h3>
                <p class="text-muted small mb-0">Extend transit validity for pass #{{ $busPass->pass_number }}.</p>
            </div>
            <a href="{{ route('applicant.passes.show', $busPass->id) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Back to Pass
            </a>
        </div>

        <!-- Existing Pass Snapshot -->
        <div class="card card-custom p-3 mb-4 bg-light border">
            <div class="row g-2 align-items-center">
                <div class="col-sm-4">
                    <span class="text-muted small d-block">Pass Number:</span>
                    <span class="fw-bold text-primary font-monospace">{{ $busPass->pass_number }}</span>
                </div>
                <div class="col-sm-4">
                    <span class="text-muted small d-block">Current Route:</span>
                    <span class="fw-semibold small">{{ $busPass->application->busRoute->route_name }}</span>
                </div>
                <div class="col-sm-4">
                    <span class="text-muted small d-block">Expiration Date:</span>
                    <span class="fw-bold text-danger">{{ \Carbon\Carbon::parse($busPass->valid_until)->format('d M Y') }}</span>
                    @if($busPass->isExpired())
                        <span class="badge bg-secondary ms-1">Expired</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="card card-custom shadow-sm border-0">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('applicant.passes.renew.submit', $busPass->id) }}" method="POST">
                    @csrf

                    <h5 class="fw-bold text-navy mb-3 pb-2 border-bottom">Renewal Options</h5>

                    <div class="mb-3">
                        <label for="requested_route_id" class="form-label fw-semibold">Select Route <span class="text-danger">*</span></label>
                        <select name="requested_route_id" id="requested_route_id" class="form-select @error('requested_route_id') is-invalid @enderror" required>
                            @foreach($routes as $route)
                                <option value="{{ $route->id }}" {{ old('requested_route_id', $busPass->application->bus_route_id) == $route->id ? 'selected' : '' }}>
                                    {{ $route->route_name }} ({{ $route->source }} ➔ {{ $route->destination }}) — ₹{{ number_format($route->fare, 2) }}/day
                                </option>
                            @endforeach
                        </select>
                        @error('requested_route_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="requested_pass_type_id" class="form-label fw-semibold">Pass Category / Duration <span class="text-danger">*</span></label>
                        <select name="requested_pass_type_id" id="requested_pass_type_id" class="form-select @error('requested_pass_type_id') is-invalid @enderror" required onchange="updateRenewalPrice()">
                            @foreach($passTypes as $pt)
                                <option value="{{ $pt->id }}" data-price="{{ $pt->price }}" {{ old('requested_pass_type_id', $busPass->application->pass_type_id) == $pt->id ? 'selected' : '' }}>
                                    {{ $pt->name }} ({{ $pt->duration_days }} Days) — ₹{{ number_format($pt->price, 2) }}
                                </option>
                            @endforeach
                        </select>
                        @error('requested_pass_type_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="requested_valid_from" class="form-label fw-semibold">Renewal Start Date <span class="text-danger">*</span></label>
                        @php
                            $defaultStart = \Carbon\Carbon::parse($busPass->valid_until)->gt(\Carbon\Carbon::today())
                                ? \Carbon\Carbon::parse($busPass->valid_until)->addDay()->format('Y-m-d')
                                : date('Y-m-d');
                        @endphp
                        <input type="date" name="requested_valid_from" id="requested_valid_from" class="form-control @error('requested_valid_from') is-invalid @enderror" value="{{ old('requested_valid_from', $defaultStart) }}" min="{{ date('Y-m-d') }}" required>
                        <div class="form-text small">New validity period begins from this date.</div>
                        @error('requested_valid_from')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="p-3 bg-light rounded-3 border mb-4 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small d-block">Estimated Renewal Fee:</span>
                            <span class="fw-bold fs-4 text-primary" id="renewalPrice">₹0.00</span>
                        </div>
                        <div class="text-muted small text-end">
                            <i class="bi bi-info-circle me-1"></i> Fee is confirmed during administrative approval.
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('applicant.passes.show', $busPass->id) }}" class="btn btn-outline-secondary px-4">Cancel</a>
                        <button type="submit" class="btn btn-warning px-5 fw-bold text-dark shadow-sm">
                            <i class="bi bi-arrow-repeat me-1"></i> Submit Renewal Request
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
    function updateRenewalPrice() {
        const select = document.getElementById('requested_pass_type_id');
        const opt = select.options[select.selectedIndex];
        const price = opt ? opt.getAttribute('data-price') : 0;
        document.getElementById('renewalPrice').textContent = price ? '₹' + parseFloat(price).toFixed(2) : '₹0.00';
    }
    updateRenewalPrice();
</script>
@endsection
