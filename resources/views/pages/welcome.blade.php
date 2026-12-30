@extends('layouts.guest')

@section('title', 'Welcome to Bus Pass Management System')

@section('content')
<!-- Hero Section -->
<section class="py-5 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 60%, #2563eb 100%);">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-3 shadow-sm">
                    <i class="bi bi-patch-check-fill me-1"></i> Digital Transit Portal
                </span>
                <h1 class="display-4 fw-extrabold mb-3 text-white">Smart & Seamless Bus Pass Management System</h1>
                <p class="lead mb-4 text-light opacity-90">
                    Apply for bus passes online, track review status in real-time, generate digital passes with verifiable QR codes, and renew expired passes in one click.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-warning btn-lg px-4 fw-bold shadow">
                                <i class="bi bi-speedometer2 me-2"></i> Open Admin Dashboard
                            </a>
                        @else
                            <a href="{{ route('applicant.dashboard') }}" class="btn btn-warning btn-lg px-4 fw-bold shadow">
                                <i class="bi bi-person-circle me-2"></i> Open Applicant Dashboard
                            </a>
                            <a href="{{ route('applicant.applications.create') }}" class="btn btn-outline-light btn-lg px-4">
                                <i class="bi bi-plus-circle me-2"></i> Apply for Pass
                            </a>
                        @endif
                    @else
                        <a href="{{ route('register') }}" class="btn btn-warning btn-lg px-4 fw-bold text-dark shadow">
                            <i class="bi bi-person-plus-fill me-2"></i> Apply for Bus Pass
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Sign In
                        </a>
                        <a href="{{ route('routes.and.types') }}" class="btn btn-link text-white text-decoration-none pt-2">
                            Browse Routes <i class="bi bi-arrow-right"></i>
                        </a>
                    @endauth
                </div>

                <!-- Academic Viva Quick Credentials Helper -->
                <div class="mt-4 p-3 rounded-3 bg-white bg-opacity-10 border border-light border-opacity-25 small">
                    <div class="fw-bold text-warning mb-1"><i class="bi bi-mortarboard-fill me-1"></i> Academic Demonstration Accounts:</div>
                    <div class="row g-2">
                        <div class="col-sm-6">
                            <span class="text-white-50">Admin Login:</span>
                            <code class="text-white bg-dark px-2 py-0.5 rounded">admin@buspass.test</code> / <code class="text-white bg-dark px-2 py-0.5 rounded">password123</code>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-white-50">Applicant Login:</span>
                            <code class="text-white bg-dark px-2 py-0.5 rounded">applicant@buspass.test</code> / <code class="text-white bg-dark px-2 py-0.5 rounded">password123</code>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 text-center">
                <div class="card card-custom p-4 shadow-lg text-dark text-start bg-white border-primary">
                    <div class="d-flex align-items-center mb-3">
                        <div class="stat-icon bg-primary text-white me-3">
                            <i class="bi bi-qr-code-scan"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Verifiable Digital Pass</h5>
                            <small class="text-muted">Instant server-side verification</small>
                        </div>
                    </div>
                    <div class="p-3 bg-light rounded-3 mb-3 border">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">System Status:</span>
                            <span class="badge bg-success">Operational 24/7</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Active Routes:</span>
                            <span class="fw-bold">{{ $activeRoutesCount }} Lines</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Pass Categories:</span>
                            <span class="fw-bold">{{ $activePassTypesCount }} Types</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">Issued Active Passes:</span>
                            <span class="fw-bold text-primary">{{ $activePassesCount }} Passes</span>
                        </div>
                    </div>
                    <a href="{{ route('routes.and.types') }}" class="btn btn-outline-primary w-100">
                        <i class="bi bi-map me-1"></i> Explore Routes & Categories
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="py-5 bg-white">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-2">Workflow</span>
            <h2 class="fw-bold text-navy">How The System Works</h2>
            <p class="text-muted">A clear, 4-step digital journey from application to boarding</p>
        </div>

        <div class="row g-4">
            <div class="col-md-3">
                <div class="card card-custom h-100 text-center p-4 card-hover">
                    <div class="stat-icon bg-light-blue text-primary mx-auto mb-3">
                        <i class="bi bi-1-circle-fill"></i>
                    </div>
                    <h5 class="fw-bold">1. Quick Register</h5>
                    <p class="text-muted small">Sign up with your email, phone, and name to create an applicant profile.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-custom h-100 text-center p-4 card-hover">
                    <div class="stat-icon bg-light-blue text-primary mx-auto mb-3">
                        <i class="bi bi-2-circle-fill"></i>
                    </div>
                    <h5 class="fw-bold">2. Submit Form</h5>
                    <p class="text-muted small">Choose your route, pass duration, upload a photo & ID proof document.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-custom h-100 text-center p-4 card-hover">
                    <div class="stat-icon bg-light-blue text-primary mx-auto mb-3">
                        <i class="bi bi-3-circle-fill"></i>
                    </div>
                    <h5 class="fw-bold">3. Admin Review</h5>
                    <p class="text-muted small">Administrator reviews uploaded papers, validates route and approves issuance.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-custom h-100 text-center p-4 card-hover">
                    <div class="stat-icon bg-light-blue text-primary mx-auto mb-3">
                        <i class="bi bi-4-circle-fill"></i>
                    </div>
                    <h5 class="fw-bold">4. Digital Pass</h5>
                    <p class="text-muted small">Access your printable digital card with secure server-verified QR code anytime.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Bus Routes -->
<section class="py-5 bg-light">
    <div class="container py-3">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-navy mb-1">Operational Bus Routes</h3>
                <p class="text-muted small mb-0">High frequency transit corridors across the city</p>
            </div>
            <a href="{{ route('routes.and.types') }}" class="btn btn-outline-primary btn-sm">
                View All Routes <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach($featuredRoutes as $route)
                <div class="col-md-6 col-lg-3">
                    <div class="card card-custom h-100 p-3 card-hover border-top border-primary border-3">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h6 class="fw-bold mb-0 text-primary">{{ $route->route_name }}</h6>
                            <span class="badge bg-success">Active</span>
                        </div>
                        <div class="mb-3 small">
                            <div class="text-muted"><i class="bi bi-geo-alt me-1 text-danger"></i> <strong>From:</strong> {{ $route->source }}</div>
                            <div class="text-muted"><i class="bi bi-geo-fill me-1 text-success"></i> <strong>To:</strong> {{ $route->destination }}</div>
                        </div>
                        <div class="mt-auto d-flex justify-content-between align-items-center pt-2 border-top">
                            <span class="small text-muted">Standard Fare:</span>
                            <span class="fw-bold text-dark fs-6">₹{{ number_format($route->fare, 2) }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Pass Categories -->
<section class="py-5 bg-white" id="pass-categories">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill fw-semibold">Dynamic Pass Plans</span>
            <h3 class="fw-bold text-navy mt-2">Popular Pass Categories</h3>
            <p class="text-muted">Concessions and plans crafted for students and faculty members</p>
        </div>

        <div class="row g-4 justify-content-center">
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

                            <p class="text-muted small mb-3">{{ $type->description ?: ($type->duration_days . ' days transit pass with ' . (float)$type->discount_percentage . '% discount.') }}</p>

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
</section>
@endsection
