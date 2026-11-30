@extends('layouts.public')
@section('title', 'Online Enrollment — Apex Driving School')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            @if(session('enrollment_success'))
                @php($info = session('enrollment_success'))
                <div class="alert alert-success shadow-sm border-0 p-4 mb-4">
                    <h4 class="alert-heading fw-bold"><i class="bi bi-check-circle-fill me-2"></i>Enrollment Submitted Successfully!</h4>
                    <p class="mb-2">Thank you, <strong>{{ $info['student_name'] }}</strong>. Your enrollment request has been registered with status <span class="badge bg-warning text-dark">Pending</span>.</p>
                    <hr>
                    <div class="row g-2 small">
                        <div class="col-sm-4"><strong>Enrollment Number:</strong><br><span class="fs-5 text-primary fw-bold">{{ $info['enrollment_no'] }}</span></div>
                        <div class="col-sm-4"><strong>Selected Course:</strong><br>{{ $info['course_name'] }}</div>
                        <div class="col-sm-4"><strong>Course Fee:</strong><br>₹{{ number_format($info['total_fee'], 2) }}</div>
                    </div>
                </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white py-3 px-4">
                    <h4 class="mb-0 fw-bold"><i class="bi bi-person-plus-fill me-2"></i>Online Student Enrollment Form</h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('public.enroll.store') }}" method="POST" novalidate>
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}"
                                       class="form-control @error('name') is-invalid @enderror" placeholder="e.g., Aarav Patel">
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="dob" class="form-label fw-semibold">Date of Birth <span class="text-danger">*</span></label>
                                <input type="date" id="dob" name="dob" value="{{ old('dob') }}"
                                       class="form-control @error('dob') is-invalid @enderror">
                                @error('dob')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-semibold">Mobile Number <span class="text-danger">*</span></label>
                                <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                                       class="form-control @error('phone') is-invalid @enderror" placeholder="e.g., 9876543210">
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror" placeholder="e.g., aarav@example.com">
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="course_id" class="form-label fw-semibold">Select Driving Course <span class="text-danger">*</span></label>
                                <select id="course_id" name="course_id" class="form-select @error('course_id') is-invalid @enderror">
                                    <option value="">-- Choose an Active Course --</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->id }}" @selected(old('course_id', $selectedCourseId) == $course->id)>
                                            {{ $course->name }} ({{ $course->vehicle_type }} - {{ $course->duration_days }} Days) — ₹{{ number_format($course->fee, 2) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('course_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="licence_type" class="form-label fw-semibold">Licence Type <span class="text-danger">*</span></label>
                                <select id="licence_type" name="licence_type" class="form-select @error('licence_type') is-invalid @enderror">
                                    <option value="">-- Select Licence Status --</option>
                                    @foreach(['New Learner', 'Existing Learner', 'Permanent'] as $type)
                                        <option value="{{ $type }}" @selected(old('licence_type') === $type)>{{ $type }}</option>
                                    @endforeach
                                </select>
                                @error('licence_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label for="address" class="form-label fw-semibold">Residential Address <span class="text-danger">*</span></label>
                                <textarea id="address" name="address" rows="3"
                                          class="form-control @error('address') is-invalid @enderror"
                                          placeholder="House/Flat No., Street, Landmark, City, PIN">{{ old('address') }}</textarea>
                                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12 pt-2">
                                <button type="submit" class="btn btn-accent btn-lg w-100">
                                    <i class="bi bi-check2-circle me-2"></i>Submit Online Enrollment
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
