@extends('layouts.public')
@section('title', 'Home — Apex Driving School')

@section('content')
<section class="hero-banner">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark mb-3 px-3 py-2">RTO Certified Driving Institute</span>
                <h1 class="display-5 fw-bold mb-3">Master Safe, Confident Driving With Certified Instructors</h1>
                <p class="lead text-light-emphasis mb-4">
                    Structured practical lessons on dual-control vehicles, flexible time slots, and end-to-end Learner & Permanent RTO driving licence assistance.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('public.enroll') }}" class="btn btn-accent btn-lg px-4">
                        <i class="bi bi-pencil-square me-2"></i>Enroll Online Now
                    </a>
                    <a href="{{ route('public.courses') }}" class="btn btn-outline-light btn-lg px-4">
                        Explore Courses
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card bg-white text-dark shadow-lg border-0 rounded-4 p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-shield-check text-primary me-2"></i>Why Learners Choose Apex</h5>
                    <ul class="list-unstyled mb-0 d-grid gap-3">
                        <li class="d-flex gap-3">
                            <i class="bi bi-car-front text-warning fs-4"></i>
                            <div><strong>Dual-Control Fleet</strong><div class="small text-muted">Modern hatchbacks, sedans, and geared/gearless two-wheelers.</div></div>
                        </li>
                        <li class="d-flex gap-3">
                            <i class="bi bi-person-check text-warning fs-4"></i>
                            <div><strong>Licensed Trainers</strong><div class="small text-muted">Patient, RTO-certified instructors with 10+ years of road experience.</div></div>
                        </li>
                        <li class="d-flex gap-3">
                            <i class="bi bi-calendar2-check text-warning fs-4"></i>
                            <div><strong>Zero-Conflict Scheduling</strong><div class="small text-muted">Dedicated 1-on-1 vehicle & instructor slot allocation.</div></div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="fw-bold mb-1">Popular Driving Courses</h2>
                <p class="text-muted mb-0">Choose a program tailored to your licence category and schedule.</p>
            </div>
            <a href="{{ route('public.courses') }}" class="btn btn-outline-primary btn-sm">View All Courses</a>
        </div>
        <div class="row g-4">
            @forelse($courses as $course)
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body d-flex flex-column">
                            <span class="badge {{ $course->vehicle_type === 'Four-Wheeler' ? 'bg-primary' : 'bg-info text-dark' }} align-self-start mb-2">
                                {{ $course->vehicle_type }}
                            </span>
                            <h5 class="card-title fw-bold">{{ $course->name }}</h5>
                            <p class="card-text small text-muted flex-grow-1">{{ Str::limit($course->description, 100) }}</p>
                            <div class="border-top pt-3 mt-2">
                                <div class="d-flex justify-content-between small mb-2">
                                    <span class="text-muted"><i class="bi bi-clock me-1"></i>{{ $course->duration_days }} Days</span>
                                    <span class="fw-bold text-primary fs-6">₹{{ number_format($course->fee, 2) }}</span>
                                </div>
                                <a href="{{ route('public.enroll', ['course' => $course->id]) }}" class="btn btn-primary w-100 btn-sm">
                                    Select & Enroll
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12"><div class="alert alert-info">Courses are currently being updated.</div></div>
            @endforelse
        </div>
    </div>
</section>
@endsection
