@extends('layouts.guest')

@section('title', 'Available Routes & Pass Categories - Bus Pass Management System')

@section('content')
<div class="bg-navy py-5 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);">
    <div class="container py-3">
        <h1 class="fw-bold mb-2">Transit Network & Pass Types</h1>
        <p class="lead opacity-75 mb-0">Explore operational transit lines and discounted commuter pass categories</p>
    </div>
</div>

<div class="container py-5">
    <!-- Search Filter -->
    <div class="card card-custom p-4 mb-5 shadow-sm">
        <form method="GET" action="{{ route('routes.and.types') }}" class="row g-3 align-items-center">
            <div class="col-md-9">
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Search by route name, source station, or destination..." value="{{ $search }}">
                </div>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-filter me-1"></i> Filter Routes
                </button>
                @if($search)
                    <a href="{{ route('routes.and.types') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Bus Routes Section -->
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold text-navy mb-0"><i class="bi bi-signpost-2-fill text-primary me-2"></i> Operational Bus Routes</h3>
                <small class="text-muted">Showing {{ $routes->count() }} active routes in the transit schedule</small>
            </div>
            @auth
                @if(Auth::user()->isApplicant())
                    <a href="{{ route('applicant.applications.create') }}" class="btn btn-success btn-sm">
                        <i class="bi bi-plus-circle me-1"></i> Apply for Pass on These Routes
                    </a>
                @endif
            @endauth
        </div>

        @if($routes->isEmpty())
            <div class="alert alert-info py-4 text-center">
                <i class="bi bi-info-circle fs-3 d-block mb-2"></i>
                No bus routes found matching "{{ $search }}". Try searching for a different keyword or reset filters.
            </div>
        @else
            <div class="row g-4">
                @foreach($routes as $route)
                    <div class="col-md-6 col-lg-4">
                        <div class="card card-custom h-100 p-4 card-hover border-top border-primary border-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="fw-bold text-navy mb-0">{{ $route->route_name }}</h5>
                                <span class="badge bg-success">Active</span>
                            </div>
                            <p class="text-muted small mb-3">{{ $route->description ?? 'Reliable city transit connection.' }}</p>

                            <div class="p-3 bg-light rounded-3 mb-3">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                                    <div>
                                        <div class="text-muted text-uppercase" style="font-size: 0.7rem;">Source</div>
                                        <div class="fw-semibold small">{{ $route->source }}</div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-geo-fill text-success me-2"></i>
                                    <div>
                                        <div class="text-muted text-uppercase" style="font-size: 0.7rem;">Destination</div>
                                        <div class="fw-semibold small">{{ $route->destination }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-auto">
                                <span class="text-muted small">Standard One-way Fare:</span>
                                <span class="fw-bold text-primary fs-5">₹{{ number_format($route->fare, 2) }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Pass Categories Section -->
    <div>
        <div class="mb-4">
            <h3 class="fw-bold text-navy mb-0"><i class="bi bi-tags-fill text-warning me-2"></i> Available Pass Categories</h3>
            <p class="text-muted small">Select any category when filling out your bus pass application</p>
        </div>

        <div class="row g-4">
            @forelse($passTypes as $type)
                @php
                    $basePrice = $type->getBasePrice(10.00);
                    $discountAmt = $type->getDiscountAmount(10.00);
                    $finalPrice = $type->getFinalPrice(10.00);
                    $userTypeLabel = ucfirst($type->user_type ?? 'All');
                    if (strtolower($type->user_type ?? '') === 'both' || strtolower($type->user_type ?? '') === 'all') {
                        $userTypeLabel = 'Student & Faculty';
                    }
                @endphp
                <div class="col-md-6 col-lg-3">
                    <div class="card card-custom h-100 p-4 text-center card-hover border d-flex flex-column justify-content-between position-relative shadow-sm">
                        @if($type->discount_percentage > 0)
                            <div class="position-absolute top-0 end-0 mt-2 me-2">
                                <span class="badge bg-danger shadow-sm">
                                    <i class="bi bi-fire me-1"></i>{{ (float)$type->discount_percentage }}% OFF
                                </span>
                            </div>
                        @endif

                        <div>
                            <div class="d-flex justify-content-center gap-1 mb-2">
                                <span class="badge {{ $type->isStudent() ? 'bg-primary' : ($type->isFaculty() ? 'bg-info text-dark' : 'bg-secondary') }}">
                                    <i class="bi {{ $type->isStudent() ? 'bi-mortarboard-fill' : ($type->isFaculty() ? 'bi-person-workspace' : 'bi-people-fill') }} me-1"></i>
                                    {{ $userTypeLabel }}
                                </span>
                                <span class="badge bg-light text-dark border">
                                    {{ $type->duration_days }} Days Pass
                                </span>
                            </div>

                            <h5 class="fw-bold text-navy mb-1">{{ $type->name }}</h5>
                            <div class="text-secondary small mb-3">
                                <strong>{{ $userTypeLabel }}</strong> &bull; <strong>{{ $type->duration_days }} Days Pass</strong> &bull;
                                <span class="text-success fw-bold">{{ (float)$type->discount_percentage }}% OFF</span>
                            </div>

                            <p class="text-muted small mb-3">{{ $type->description ?: ($type->duration_days . ' days validity with ' . (float)$type->discount_percentage . '% discount.') }}</p>

                            <!-- Price Breakdown Box -->
                            <div class="p-3 bg-light rounded-3 border mb-3 text-start small">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Original Base Price:</span>
                                    <span class="fw-semibold {{ $type->discount_percentage > 0 ? 'text-decoration-line-through text-muted' : 'text-dark' }}">
                                        ₹{{ number_format($basePrice, 2) }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Discount ({{ (float)$type->discount_percentage }}%):</span>
                                    <span class="text-success fw-bold">
                                        -₹{{ number_format($discountAmt, 2) }}
                                    </span>
                                </div>
                                <hr class="my-1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-navy">Final Payable Price:</span>
                                    <span class="fs-5 fw-extrabold text-primary">
                                        ₹{{ number_format($finalPrice, 2) }}
                                    </span>
                                </div>
                            </div>
                            <div class="text-muted text-center" style="font-size: 0.75rem;">
                                * Sample fare calculated on ₹10/day base route
                            </div>
                        </div>

                        <div class="mt-3">
                            @auth
                                @if(Auth::user()->isApplicant())
                                    <a href="{{ route('applicant.applications.create', ['pass_type_id' => $type->id]) }}" class="btn btn-primary w-100 fw-semibold shadow-sm">
                                        Apply for This Pass <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                @else
                                    <a href="{{ route('admin.pass-types.edit', $type->id) }}" class="btn btn-outline-primary w-100 fw-semibold">
                                        Edit Pass Category
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('register', ['pass_type_id' => $type->id]) }}" class="btn btn-primary w-100 fw-semibold shadow-sm">
                                    Apply for This Pass <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-4">
                    <p>No active pass categories currently configured.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
