@extends('layouts.public')
@section('title', 'Driving Courses — Apex Driving School')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold">RTO-Approved Driving Courses</h1>
        <p class="text-muted">Transparent fees, certified instructors, and flexible morning/evening slots.</p>
    </div>
    <div class="row g-4">
        @foreach($courses as $course)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between">
                        <span class="badge {{ $course->vehicle_type === 'Four-Wheeler' ? 'bg-primary' : 'bg-success' }}">{{ $course->vehicle_type }}</span>
                        <span class="fw-bold text-muted small">{{ $course->duration_days }} Days</span>
                    </div>
                    <div class="card-body px-4">
                        <h4 class="fw-bold">{{ $course->name }}</h4>
                        <p class="text-muted small">{{ $course->description }}</p>
                    </div>
                    <div class="card-footer bg-white border-0 px-4 pb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted small">Total Course Fee</span>
                            <span class="fs-4 fw-bold text-primary">₹{{ number_format($course->fee, 2) }}</span>
                        </div>
                        <a href="{{ route('public.enroll', ['course' => $course->id]) }}" class="btn btn-accent w-100">
                            Enroll in This Course
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
