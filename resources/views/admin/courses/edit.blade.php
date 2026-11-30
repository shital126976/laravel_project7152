@extends('layouts.admin')
@section('title', isset($course) ? 'Edit Course' : 'Add Course')
@section('page_title', isset($course) ? 'Edit Driving Course' : 'Add New Driving Course')

@section('content')
<div class="card border-0 shadow-sm col-lg-7">
    <div class="card-body p-4">
        <form action="{{ isset($course) ? route('admin.courses.update', $course) : route('admin.courses.store') }}" method="POST">
            @csrf
            @if(isset($course)) @method('PUT') @endif
            <div class="mb-3">
                <label class="form-label fw-semibold">Course Name *</label>
                <input type="text" name="name" value="{{ old('name', $course->name ?? '') }}" class="form-control @error('name') is-invalid @enderror">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Vehicle Type *</label>
                    <select name="vehicle_type" class="form-select @error('vehicle_type') is-invalid @enderror">
                        @foreach(['Two-Wheeler', 'Four-Wheeler'] as $vt)
                            <option value="{{ $vt }}" @selected(old('vehicle_type', $course->vehicle_type ?? '') === $vt)>{{ $vt }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Duration (Days) *</label>
                    <input type="number" name="duration_days" value="{{ old('duration_days', $course->duration_days ?? 21) }}" class="form-control @error('duration_days') is-invalid @enderror">
                    @error('duration_days')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Total Course Fee (₹) *</label>
                    <input type="number" step="0.01" name="fee" value="{{ old('fee', $course->fee ?? '') }}" class="form-control @error('fee') is-invalid @enderror">
                    @error('fee')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description', $course->description ?? '') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Status *</label>
                <select name="is_active" class="form-select">
                    <option value="1" @selected(old('is_active', $course->is_active ?? 1) == 1)>Active (Visible on Public Form)</option>
                    <option value="0" @selected(old('is_active', $course->is_active ?? 1) == 0)>Inactive (Hidden)</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">{{ isset($course) ? 'Update Course' : 'Create Course' }}</button>
            <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
