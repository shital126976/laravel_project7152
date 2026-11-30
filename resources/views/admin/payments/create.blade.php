@extends('layouts.admin')
@section('title', 'Record Payment')
@section('page_title', 'Record Fee Payment')

@section('content')
<div class="card border-0 shadow-sm col-lg-7">
    <div class="card-body p-4">
        <form action="{{ route('admin.payments.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Select Enrollment with Pending Balance *</label>
                <select name="enrollment_id" class="form-select @error('enrollment_id') is-invalid @enderror">
                    <option value="">-- Choose Enrollment --</option>
                    @foreach($enrollments as $enr)
                        <option value="{{ $enr->id }}" @selected(old('enrollment_id', $selectedEnrollmentId) == $enr->id)>
                            {{ $enr->enrollment_no }} — {{ $enr->student->name }} (Total: ₹{{ number_format($enr->total_fee, 2) }} | Balance: ₹{{ number_format($enr->balance, 2) }})
                        </option>
                    @endforeach
                </select>
                @error('enrollment_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Amount (₹) *</label>
                    <input type="number" step="0.01" name="amount" value="{{ old('amount') }}" class="form-control @error('amount') is-invalid @enderror">
                    @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Payment Mode *</label>
                    <select name="mode" class="form-select @error('mode') is-invalid @enderror">
                        @foreach(['Cash', 'UPI', 'Card', 'Bank Transfer'] as $mode)
                            <option value="{{ $mode }}" @selected(old('mode') === $mode)>{{ $mode }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Payment Date *</label>
                    <input type="date" name="paid_on" value="{{ old('paid_on', today()->toDateString()) }}" class="form-control @error('paid_on') is-invalid @enderror">
                    @error('paid_on')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <button type="submit" class="btn btn-success">Record Payment & Generate Receipt</button>
            <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
