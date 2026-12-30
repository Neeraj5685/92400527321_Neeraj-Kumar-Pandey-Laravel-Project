<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bus Pass Management System')</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Custom Application CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @yield('styles')
</head>
<body>
    <!-- Top Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-navy sticky-top">
        <div class="container">
            <a class="navbar-brand navbar-brand-custom d-flex align-items-center" href="{{ route('home') }}">
                <i class="bi bi-bus-front-fill me-2 fs-4 text-warning"></i>
                <span>BusPass Portal</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarGuestContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarGuestContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active fw-bold' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active fw-bold' : '' }}" href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('routes.and.types') ? 'active fw-bold' : '' }}" href="{{ route('routes.and.types') }}">Routes & Pass Types</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm px-3">
                                <i class="bi bi-speedometer2 me-1"></i> Admin Panel
                            </a>
                        @else
                            <a href="{{ route('applicant.dashboard') }}" class="btn btn-warning btn-sm px-3 text-dark fw-bold">
                                <i class="bi bi-person-circle me-1"></i> My Dashboard
                            </a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Log In
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm px-3 shadow-sm">
                            <i class="bi bi-person-plus me-1"></i> Apply / Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white pt-4 pb-3 mt-5 border-top border-secondary">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-md-5">
                    <h6 class="fw-bold text-white mb-2 text-uppercase small tracking-wide">Quick Links</h6>
                    <ul class="list-inline mb-0 text-secondary small">
                        <li class="list-inline-item me-3"><a href="{{ route('home') }}" class="text-secondary text-decoration-none"><i class="bi bi-chevron-right text-primary me-1"></i>Home</a></li>
                        <li class="list-inline-item me-3"><a href="{{ route('about') }}" class="text-secondary text-decoration-none"><i class="bi bi-chevron-right text-primary me-1"></i>About Us</a></li>
                        <li class="list-inline-item me-3"><a href="{{ route('routes.and.types') }}" class="text-secondary text-decoration-none"><i class="bi bi-chevron-right text-primary me-1"></i>Bus Routes</a></li>
                        <li class="list-inline-item"><a href="{{ route('routes.and.types') }}" class="text-secondary text-decoration-none"><i class="bi bi-chevron-right text-primary me-1"></i>Pass Categories</a></li>
                    </ul>
                </div>
                <div class="col-md-7">
                    @php
                        $footerAdmin = $adminContact ?? \App\Models\User::where('role', 'admin')->first();
                        $adminEmail = $footerAdmin?->email ?? 'admin@buspass.test';
                        $adminPhone = $footerAdmin?->phone ?? '9876543210';
                    @endphp
                    <div class="d-flex flex-wrap justify-content-md-end gap-3 text-secondary small">
                        <span><i class="bi bi-geo-alt-fill me-1 text-warning"></i>Central Transit Bhavan</span>
                        <span>
                            <i class="bi bi-telephone-fill me-1 text-warning"></i>
                            @if(!empty($adminPhone))
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $adminPhone) }}" class="text-secondary text-decoration-none">+91 {{ $adminPhone }}</a>
                            @else
                                <span class="text-muted">Phone not configured</span>
                            @endif
                        </span>
                        <span>
                            <i class="bi bi-envelope-fill me-1 text-warning"></i>
                            <a href="mailto:{{ $adminEmail }}" class="text-secondary text-decoration-none">{{ $adminEmail }}</a>
                        </span>
                        <span><i class="bi bi-clock-fill me-1 text-warning"></i>Mon - Sat: 9:00 AM - 6:00 PM</span>
                    </div>
                </div>
            </div>
            <hr class="border-secondary my-3 opacity-25">
            <div class="text-center text-secondary small">
                &copy; {{ date('Y') }} Bus Pass Management System. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
