<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Apex Driving School') — RTO Approved Motor Training</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/dsms.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background-color: var(--dsms-primary);">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('public.home') }}">
                <i class="bi bi-car-front-fill text-warning fs-4"></i>
                <span>APEX DRIVING SCHOOL</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="publicNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('public.home') ? 'active fw-semibold' : '' }}" href="{{ route('public.home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('public.about') ? 'active fw-semibold' : '' }}" href="{{ route('public.about') }}">About Us</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('public.courses') ? 'active fw-semibold' : '' }}" href="{{ route('public.courses') }}">Courses</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('public.contact') ? 'active fw-semibold' : '' }}" href="{{ route('public.contact') }}">Contact</a></li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-accent btn-sm px-3" href="{{ route('public.enroll') }}">Enroll Online</a>
                    </li>
                    <li class="nav-item ms-lg-1">
                        @auth
                            <a class="btn btn-outline-light btn-sm px-3" href="{{ route('admin.dashboard') }}">Dashboard</a>
                        @else
                            <a class="btn btn-outline-light btn-sm px-3" href="{{ route('login') }}">Staff Login</a>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="text-light py-5 mt-5" style="background-color: var(--dsms-primary);">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5 class="fw-bold text-warning">Apex Driving School</h5>
                    <p class="small text-light-emphasis">Government-approved motor driving training institute offering structured Two-Wheeler and Four-Wheeler courses with dual-control vehicles and certified instructors.</p>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold">Quick Links</h6>
                    <ul class="list-unstyled small">
                        <li><a href="{{ route('public.courses') }}" class="text-decoration-none text-light">Driving Courses</a></li>
                        <li><a href="{{ route('public.enroll') }}" class="text-decoration-none text-light">Online Enrollment</a></li>
                        <li><a href="{{ route('public.about') }}" class="text-decoration-none text-light">About Our Fleet</a></li>
                        <li><a href="{{ route('login') }}" class="text-decoration-none text-light">Admin / Staff Portal</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold">Contact Center</h6>
                    <p class="small mb-1"><i class="bi bi-geo-alt me-2 text-warning"></i>102 Kalawad Road, Rajkot, Gujarat 360005</p>
                    <p class="small mb-1"><i class="bi bi-telephone me-2 text-warning"></i>+91 98765 43210</p>
                    <p class="small mb-0"><i class="bi bi-envelope me-2 text-warning"></i>admissions@apexdrivingschool.in</p>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="text-center small text-light-emphasis">
                &copy; {{ date('Y') }} Apex Driving School Management System. All rights reserved.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
