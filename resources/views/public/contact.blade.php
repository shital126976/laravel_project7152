@extends('layouts.public')
@section('title', 'Contact Us — Apex Driving School')

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-5">
            <h2 class="fw-bold mb-3">Get in Touch</h2>
            <p class="text-muted">Have questions about RTO learner licence tests, batch timings, or dual-control cars? Reach out to our admissions desk.</p>
            <div class="card border-0 shadow-sm p-4 mt-4">
                <p class="mb-3"><i class="bi bi-geo-alt-fill text-primary me-2"></i><strong>Branch Office:</strong> 102 Kalawad Road, Rajkot, Gujarat 360005</p>
                <p class="mb-3"><i class="bi bi-telephone-fill text-primary me-2"></i><strong>Phone:</strong> +91 98765 43210</p>
                <p class="mb-3"><i class="bi bi-envelope-fill text-primary me-2"></i><strong>Email:</strong> admissions@apexdrivingschool.in</p>
                <p class="mb-0"><i class="bi bi-clock-fill text-primary me-2"></i><strong>Hours:</strong> Mon – Sat, 7:00 AM – 8:00 PM</p>
            </div>
        </div>
        <div class="col-lg-7">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="card border-0 shadow-sm p-4">
                <h4 class="fw-bold mb-3">Send an Inquiry</h4>
                <form action="{{ route('public.contact.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Your Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror">
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea name="message" rows="4" class="form-control @error('message') is-invalid @enderror">{{ old('message') }}</textarea>
                        @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary px-4">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
