@extends('layouts.admin')
@section('title', isset($instructor) ? 'Edit Instructor' : 'Add Instructor')
@section('page_title', isset($instructor) ? 'Edit Instructor' : 'Add New Instructor')

@section('content')
<div class="card border-0 shadow-sm col-lg-6">
    <div class="card-body p-4">
        <form action="{{ isset($instructor) ? route('admin.instructors.update', $instructor) : route('admin.instructors.store') }}" method="POST">
            @csrf @if(isset($instructor)) @method('PUT') @endif
            <div class="mb-3">
                <label class="form-label fw-semibold">Instructor Name *</label>
                <input type="text" name="name" value="{{ old('name', $instructor->name ?? '') }}" class="form-control @error('name') is-invalid @enderror">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Phone Number *</label>
                <input type="text" name="phone" value="{{ old('phone', $instructor->phone ?? '') }}" class="form-control @error('phone') is-invalid @enderror">
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Instructor Licence Number *</label>
                <input type="text" name="licence_no" value="{{ old('licence_no', $instructor->licence_no ?? '') }}" class="form-control @error('licence_no') is-invalid @enderror">
                @error('licence_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Status *</label>
                <select name="status" class="form-select">
                    <option value="Active" @selected(old('status', $instructor->status ?? 'Active') === 'Active')>Active</option>
                    <option value="On Leave" @selected(old('status', $instructor->status ?? '') === 'On Leave')>On Leave</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Save Instructor</button>
            <a href="{{ route('admin.instructors.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
