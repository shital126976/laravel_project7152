@extends('layouts.admin')
@section('title', $enrollment->enrollment_no)
@section('page_title', 'Manage Enrollment, Driving Test & Licence')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">
                Workflow Update — {{ $enrollment->enrollment_no }} ({{ $enrollment->student->name }})
            </div>
            <div class="card-body">
                @if($enrollment->isClosed())
                    <div class="alert alert-secondary">
                        This enrollment is marked <strong>{{ $enrollment->status }}</strong> and is locked as a closed record.
                    </div>
                @endif

                <form action="{{ route('admin.enrollments.status', $enrollment) }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Enrollment Status *</label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" @disabled($enrollment->isClosed())>
                                @foreach($enrollment->allowedNextStatuses() as $st)
                                    <option value="{{ $st }}" @selected(old('status', $enrollment->status) === $st)>{{ $st }}</option>
                                @endforeach
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Driving Test Date</label>
                            <input type="date" name="test_date" value="{{ old('test_date', $enrollment->test_date?->toDateString()) }}"
                                   class="form-control @error('test_date') is-invalid @enderror" @disabled($enrollment->isClosed())>
                            @error('test_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Test Result</label>
                            <select name="test_result" class="form-select @error('test_result') is-invalid @enderror" @disabled($enrollment->isClosed())>
                                <option value="">-- Select Result --</option>
                                @foreach(['Pending', 'Pass', 'Fail'] as $res)
                                    <option value="{{ $res }}" @selected(old('test_result', $enrollment->test_result) === $res)>{{ $res }}</option>
                                @endforeach
                            </select>
                            @error('test_result')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Licence Status</label>
                            <select name="licence_status" class="form-select" @disabled($enrollment->isClosed())>
                                @foreach(['Not Applied', 'Learner Issued', 'Test Passed', 'Permanent Issued'] as $ls)
                                    <option value="{{ $ls }}" @selected(old('licence_status', $enrollment->licence_status) === $ls)>{{ $ls }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Licence Number</label>
                            <input type="text" name="licence_number" value="{{ old('licence_number', $enrollment->licence_number) }}"
                                   class="form-control" placeholder="e.g., GJ03-20260012345" @disabled($enrollment->isClosed())>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Licence Issue Date</label>
                            <input type="date" name="licence_issue_date" value="{{ old('licence_issue_date', $enrollment->licence_issue_date?->toDateString()) }}"
                                   class="form-control" @disabled($enrollment->isClosed())>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Driving Test Remarks</label>
                            <textarea name="test_remarks" rows="2" class="form-control" @disabled($enrollment->isClosed())>{{ old('test_remarks', $enrollment->test_remarks) }}</textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Admin Remarks</label>
                            <textarea name="admin_remarks" rows="2" class="form-control" @disabled($enrollment->isClosed())>{{ old('admin_remarks', $enrollment->admin_remarks) }}</textarea>
                        </div>

                        @if(!$enrollment->isClosed())
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Update Enrollment & Test Info</button>
                                <a href="{{ route('admin.students.show', $enrollment->student_id) }}" class="btn btn-outline-secondary">Student Profile</a>
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm p-4">
            <h6 class="fw-bold mb-3">Enrollment Summary</h6>
            <p class="mb-1"><strong>Student:</strong> {{ $enrollment->student->name }}</p>
            <p class="mb-1"><strong>Course:</strong> {{ $enrollment->course->name }} ({{ $enrollment->course->vehicle_type }})</p>
            <p class="mb-1"><strong>Total Course Fee:</strong> ₹{{ number_format($enrollment->total_fee, 2) }}</p>
            <p class="mb-1"><strong>Paid:</strong> ₹{{ number_format($enrollment->amount_paid, 2) }}</p>
            <p class="mb-3"><strong>Outstanding Balance:</strong> <span class="text-danger fw-bold">₹{{ number_format($enrollment->balance, 2) }}</span></p>
            <div class="small text-muted">
                <strong>Workflow Note:</strong> Pending &rarr; In Training &rarr; Test Scheduled &rarr; Completed. If a learner fails the driving test, set Test Result to <em>Fail</em> and transition status back to <em>In Training</em> for additional lessons.
            </div>
        </div>
    </div>
</div>
@endsection
