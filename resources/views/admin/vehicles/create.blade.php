@extends('layouts.admin')
@section('title', isset($vehicle) ? 'Edit Vehicle' : 'Add Vehicle')
@section('page_title', isset($vehicle) ? 'Edit Training Vehicle' : 'Add New Training Vehicle')

@section('content')
<div class="card border-0 shadow-sm col-lg-6">
    <div class="card-body p-4">
        <form action="{{ isset($vehicle) ? route('admin.vehicles.update', $vehicle) : route('admin.vehicles.store') }}" method="POST">
            @csrf @if(isset($vehicle)) @method('PUT') @endif
            <div class="mb-3">
                <label class="form-label fw-semibold">Registration Number *</label>
                <input type="text" name="reg_no" value="{{ old('reg_no', $vehicle->reg_no ?? '') }}" class="form-control @error('reg_no') is-invalid @enderror" placeholder="e.g., GJ-03-AB-1234">
                @error('reg_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Vehicle Type *</label>
                <select name="type" class="form-select">
                    <option value="Two-Wheeler" @selected(old('type', $vehicle->type ?? '') === 'Two-Wheeler')>Two-Wheeler</option>
                    <option value="Four-Wheeler" @selected(old('type', $vehicle->type ?? '') === 'Four-Wheeler')>Four-Wheeler</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Status *</label>
                <select name="status" class="form-select">
                    <option value="Available" @selected(old('status', $vehicle->status ?? 'Available') === 'Available')>Available</option>
                    <option value="Under Service" @selected(old('status', $vehicle->status ?? '') === 'Under Service')>Under Service</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Save Vehicle</button>
            <a href="{{ route('admin.vehicles.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
