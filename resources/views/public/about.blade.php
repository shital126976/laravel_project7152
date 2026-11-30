@extends('layouts.public')
@section('title', 'About Us — Apex Driving School')

@section('content')
<div class="container py-5">
    <div class="row align-items-center g-5">
        <div class="col-lg-6">
            <span class="badge bg-primary mb-2">About Our Institute</span>
            <h1 class="fw-bold mb-3">Building Responsible Drivers Since 2012</h1>
            <p class="text-muted">Apex Driving School combines defensive road-safety theory with hands-on practical driving sessions. Every student receives individualized progress tracking, simulator orientation, and mock RTO test preparation.</p>
            <div class="row g-3 mt-3">
                <div class="col-6">
                    <div class="p-3 bg-white rounded shadow-sm border-start border-4 border-primary">
                        <h3 class="fw-bold mb-0">5,000+</h3>
                        <small class="text-muted">Licensed Graduates</small>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 bg-white rounded shadow-sm border-start border-4 border-warning">
                        <h3 class="fw-bold mb-0">96%</h3>
                        <small class="text-muted">First-Attempt RTO Pass Rate</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-3">Our 4-Stage Training Methodology</h5>
                <ol class="list-group list-group-numbered list-group-flush">
                    <li class="list-group-item">Vehicle controls, cockpit drill, and traffic sign fundamentals</li>
                    <li class="list-group-item">Controlled track practice: clutch balance, steering, and reversing</li>
                    <li class="list-group-item">Real-world city traffic, highway lane discipline, and night driving</li>
                    <li class="list-group-item">RTO test track simulation (8-track, H-track, gradient stop)</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection
