@extends('layouts.admin')
@section('title', isset($staff) ? 'Edit Account' : 'Create Account')
@section('page_title', isset($staff) ? 'Edit User Account' : 'Create Admin / Staff Account')

@section('content')
<div class="card border-0 shadow-sm col-lg-6">
    <div class="card-body p-4">
        <form action="{{ isset($staff) ? route('admin.staff.update', $staff) : route('admin.staff.store') }}" method="POST">
            @csrf @if(isset($staff)) @method('PUT') @endif
            <div class="mb-3">
                <label class="form-label fw-semibold">Full Name *</label>
                <input type="text" name="name" value="{{ old('name', $staff->name ?? '') }}" class="form-control @error('name') is-invalid @enderror">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Email *</label>
                <input type="email" name="email" value="{{ old('email', $staff->email ?? '') }}" class="form-control @error('email') is-invalid @enderror">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Role *</label>
                <select name="role" class="form-select">
                    <option value="staff" @selected(old('role', $staff->role ?? 'staff') === 'staff')>Staff</option>
                    <option value="admin" @selected(old('role', $staff->role ?? '') === 'admin')>Administrator</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Password {{ isset($staff) ? '(Leave blank to keep current)' : '*' }}</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Save Account</button>
            <a href="{{ route('admin.staff.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
