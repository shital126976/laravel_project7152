@extends('layouts.admin')
@section('title', 'Edit Student')
@section('page_title', 'Edit Student Profile')

@section('content')
<div class="card border-0 shadow-sm col-lg-8">
    <div class="card-body p-4">
        <form action="{{ route('admin.students.update', $student) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name', $student->name) }}" class="form-control @error('name') is-invalid @enderror">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Date of Birth *</label>
                    <input type="date" name="dob" value="{{ old('dob', $student->dob->toDateString()) }}" class="form-control @error('dob') is-invalid @enderror">
                    @error('dob')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Phone *</label>
                    <input type="text" name="phone" value="{{ old('phone', $student->phone) }}" class="form-control @error('phone') is-invalid @enderror">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email *</label>
                    <input type="email" name="email" value="{{ old('email', $student->email) }}" class="form-control @error('email') is-invalid @enderror">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Licence Type *</label>
                    <select name="licence_type" class="form-select @error('licence_type') is-invalid @enderror">
                        @foreach(['New Learner', 'Existing Learner', 'Permanent'] as $lt)
                            <option value="{{ $lt }}" @selected(old('licence_type', $student->licence_type) === $lt)>{{ $lt }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Address *</label>
                    <textarea name="address" rows="2" class="form-control @error('address') is-invalid @enderror">{{ old('address', $student->address) }}</textarea>
                    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Update Profile</button>
                    <a href="{{ route('admin.students.show', $student) }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
