@extends('layouts.admin')
@section('title', isset($lesson) ? 'Edit Lesson' : 'Schedule Lesson')
@section('page_title', isset($lesson) ? 'Update Practical Lesson' : 'Schedule New Practical Lesson')

@section('content')
<div class="card border-0 shadow-sm col-lg-8">
    <div class="card-body p-4">
        <form action="{{ isset($lesson) ? route('admin.lessons.update', $lesson) : route('admin.lessons.store') }}" method="POST">
            @csrf @if(isset($lesson)) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold">Student Enrollment *</label>
                    <select name="enrollment_id" class="form-select @error('enrollment_id') is-invalid @enderror">
                        <option value="">-- Select Active Enrollment --</option>
                        @foreach($enrollments as $enr)
                            <option value="{{ $enr->id }}" @selected(old('enrollment_id', $lesson->enrollment_id ?? $selectedEnrollmentId ?? '') == $enr->id)>
                                {{ $enr->enrollment_no }} — {{ $enr->student->name }} ({{ $enr->course->name }} - {{ $enr->course->vehicle_type }})
                            </option>
                        @endforeach
                    </select>
                    @error('enrollment_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Instructor (Active Only) *</label>
                    <select name="instructor_id" class="form-select @error('instructor_id') is-invalid @enderror">
                        <option value="">-- Select Instructor --</option>
                        @foreach($instructors as $inst)
                            <option value="{{ $inst->id }}" @selected(old('instructor_id', $lesson->instructor_id ?? '') == $inst->id)>{{ $inst->name }} ({{ $inst->status }})</option>
                        @endforeach
                    </select>
                    @error('instructor_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Training Vehicle (Available Only) *</label>
                    <select name="vehicle_id" class="form-select @error('vehicle_id') is-invalid @enderror">
                        <option value="">-- Select Vehicle --</option>
                        @foreach($vehicles as $v)
                            <option value="{{ $v->id }}" @selected(old('vehicle_id', $lesson->vehicle_id ?? '') == $v->id)>{{ $v->reg_no }} — {{ $v->type }}</option>
                        @endforeach
                    </select>
                    @error('vehicle_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Lesson Date *</label>
                    <input type="date" name="lesson_date" value="{{ old('lesson_date', isset($lesson) ? $lesson->lesson_date->toDateString() : today()->toDateString()) }}" class="form-control @error('lesson_date') is-invalid @enderror">
                    @error('lesson_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Start Time *</label>
                    <input type="time" name="start_time" value="{{ old('start_time', isset($lesson) ? substr($lesson->start_time, 0, 5) : '08:00') }}" class="form-control @error('start_time') is-invalid @enderror">
                    @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">End Time *</label>
                    <input type="time" name="end_time" value="{{ old('end_time', isset($lesson) ? substr($lesson->end_time, 0, 5) : '09:00') }}" class="form-control @error('end_time') is-invalid @enderror">
                    @error('end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Lesson Status *</label>
                    <select name="status" class="form-select">
                        @foreach(['Scheduled', 'Completed', 'Missed'] as $st)
                            <option value="{{ $st }}" @selected(old('status', $lesson->status ?? 'Scheduled') === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-primary">Save Lesson Schedule</button>
                    <a href="{{ route('admin.lessons.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
