@extends('layouts.admin')
@section('title', 'Reports & Analytics')
@section('page_title', 'Reports & Analytics')

@section('content')
<div class="card border-0 shadow-sm mb-4 no-print">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Report Category</label>
                <select name="type" class="form-select">
                    <option value="enrollments" @selected($reportType === 'enrollments')>Student Enrollments</option>
                    <option value="courses" @selected($reportType === 'courses')>Course-wise Enrollment</option>
                    <option value="instructors" @selected($reportType === 'instructors')>Instructor-wise Lessons</option>
                    <option value="vehicles" @selected($reportType === 'vehicles')>Vehicle Usage</option>
                    <option value="fees" @selected($reportType === 'fees')>Fee Collection</option>
                    <option value="pending_fees" @selected($reportType === 'pending_fees')>Pending Fee Balances</option>
                    <option value="completed" @selected($reportType === 'completed')>Completed Courses</option>
                    <option value="tests" @selected($reportType === 'tests')>Driving Test Results</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">From Date</label>
                <input type="date" name="from_date" value="{{ $fromDate }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">To Date</label>
                <input type="date" name="to_date" value="{{ $toDate }}" class="form-control">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Generate</button>
                <button type="button" onclick="window.print()" class="btn btn-outline-dark"><i class="bi bi-printer"></i></button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm p-4">
    <div class="d-flex justify-content-between mb-3">
        <h5 class="fw-bold text-uppercase mb-0">{{ str_replace('_', ' ', $reportType) }} REPORT</h5>
        <span class="text-muted small">Period: {{ $fromDate }} to {{ $toDate }}</span>
    </div>

    @if($reportType === 'enrollments')
        <table class="table table-bordered table-sm">
            <thead class="table-light"><tr><th>Enrollment #</th><th>Student</th><th>Course</th><th>Status</th><th>Fee</th><th>Date</th></tr></thead>
            <tbody>
                @foreach($enrollments as $e)
                    <tr><td>{{ $e->enrollment_no }}</td><td>{{ $e->student->name }}</td><td>{{ $e->course->name }}</td><td>{{ $e->status }}</td><td>₹{{ number_format($e->total_fee, 2) }}</td><td>{{ $e->created_at->format('d M Y') }}</td></tr>
                @endforeach
            </tbody>
        </table>
    @elseif($reportType === 'courses')
        <table class="table table-bordered table-sm">
            <thead class="table-light"><tr><th>Course</th><th>Vehicle Type</th><th>Fee</th><th>Enrollments (Period)</th><th>Total Completed</th></tr></thead>
            <tbody>
                @foreach($coursesReport as $c)
                    <tr><td>{{ $c->name }}</td><td>{{ $c->vehicle_type }}</td><td>₹{{ number_format($c->fee, 2) }}</td><td>{{ $c->period_enrollments_count }}</td><td>{{ $c->completed_count }}</td></tr>
                @endforeach
            </tbody>
        </table>
    @elseif($reportType === 'instructors')
        <table class="table table-bordered table-sm">
            <thead class="table-light"><tr><th>Instructor</th><th>Licence #</th><th>Status</th><th>Total Lessons</th><th>Completed Lessons</th></tr></thead>
            <tbody>
                @foreach($instructorsReport as $i)
                    <tr><td>{{ $i->name }}</td><td>{{ $i->licence_no }}</td><td>{{ $i->status }}</td><td>{{ $i->total_lessons }}</td><td>{{ $i->completed_lessons }}</td></tr>
                @endforeach
            </tbody>
        </table>
    @elseif($reportType === 'vehicles')
        <table class="table table-bordered table-sm">
            <thead class="table-light"><tr><th>Registration #</th><th>Type</th><th>Status</th><th>Lessons Conducted (Period)</th></tr></thead>
            <tbody>
                @foreach($vehiclesReport as $v)
                    <tr><td>{{ $v->reg_no }}</td><td>{{ $v->type }}</td><td>{{ $v->status }}</td><td>{{ $v->usage_count }}</td></tr>
                @endforeach
            </tbody>
        </table>
    @elseif($reportType === 'fees')
        <table class="table table-bordered table-sm">
            <thead class="table-light"><tr><th>Receipt #</th><th>Date</th><th>Student</th><th>Enrollment #</th><th>Mode</th><th class="text-end">Amount</th></tr></thead>
            <tbody>
                @foreach($paymentsReport as $p)
                    <tr><td>{{ $p->receipt_no }}</td><td>{{ $p->paid_on->format('d M Y') }}</td><td>{{ $p->enrollment->student->name }}</td><td>{{ $p->enrollment->enrollment_no }}</td><td>{{ $p->mode }}</td><td class="text-end">₹{{ number_format($p->amount, 2) }}</td></tr>
                @endforeach
            </tbody>
            <tfoot><tr><th colspan="5" class="text-end">Total Collected</th><th class="text-end">₹{{ number_format($paymentsReport->sum('amount'), 2) }}</th></tr></tfoot>
        </table>
    @elseif($reportType === 'pending_fees')
        <table class="table table-bordered table-sm">
            <thead class="table-light"><tr><th>Enrollment #</th><th>Student</th><th>Course</th><th>Total Fee</th><th>Paid</th><th>Pending Balance</th></tr></thead>
            <tbody>
                @foreach($pendingBalances as $pb)
                    <tr><td>{{ $pb->enrollment_no }}</td><td>{{ $pb->student->name }}</td><td>{{ $pb->course->name }}</td><td>₹{{ number_format($pb->total_fee, 2) }}</td><td>₹{{ number_format($pb->amount_paid, 2) }}</td><td class="text-danger fw-bold">₹{{ number_format($pb->balance, 2) }}</td></tr>
                @endforeach
            </tbody>
        </table>
    @elseif($reportType === 'completed')
        <table class="table table-bordered table-sm">
            <thead class="table-light"><tr><th>Enrollment #</th><th>Student</th><th>Course</th><th>Licence #</th><th>Licence Status</th></tr></thead>
            <tbody>
                @foreach($completedEnrollments as $ce)
                    <tr><td>{{ $ce->enrollment_no }}</td><td>{{ $ce->student->name }}</td><td>{{ $ce->course->name }}</td><td>{{ $ce->licence_number ?? '—' }}</td><td>{{ $ce->licence_status }}</td></tr>
                @endforeach
            </tbody>
        </table>
    @elseif($reportType === 'tests')
        <table class="table table-bordered table-sm">
            <thead class="table-light"><tr><th>Test Date</th><th>Enrollment #</th><th>Student</th><th>Course</th><th>Result</th><th>Remarks</th></tr></thead>
            <tbody>
                @foreach($testResults as $tr)
                    <tr><td>{{ $tr->test_date->format('d M Y') }}</td><td>{{ $tr->enrollment_no }}</td><td>{{ $tr->student->name }}</td><td>{{ $tr->course->name }}</td><td>{{ $tr->test_result ?? 'Pending' }}</td><td>{{ $tr->test_remarks }}</td></tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
