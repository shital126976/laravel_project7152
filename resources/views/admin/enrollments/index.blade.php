@extends('layouts.admin')
@section('title', 'Enrollments')
@section('page_title', 'Enrollments & Driving Test Tracking')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Search Enrollment # / Student / Phone</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Course</label>
                <select name="course_id" class="form-select">
                    <option value="">All Courses</option>
                    @foreach($courses as $c)
                        <option value="{{ $c->id }}" @selected(request('course_id') == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    @foreach(['Pending', 'In Training', 'Test Scheduled', 'Completed', 'Cancelled'] as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Enrollment #</th>
                    <th>Student</th>
                    <th>Course</th>
                    <th>Fee Balance</th>
                    <th>Status</th>
                    <th>Test Date / Result</th>
                    <th>Licence Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($enrollments as $enr)
                    <tr>
                        <td class="fw-bold">{{ $enr->enrollment_no }}</td>
                        <td>{{ $enr->student->name }}<div class="small text-muted">{{ $enr->student->phone }}</div></td>
                        <td>{{ $enr->course->name }}</td>
                        <td>₹{{ number_format($enr->balance, 2) }}</td>
                        <td><span class="badge bg-primary">{{ $enr->status }}</span></td>
                        <td>{{ $enr->test_date?->format('d M Y') ?? '—' }} ({{ $enr->test_result ?? 'Pending' }})</td>
                        <td>{{ $enr->licence_status }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.enrollments.show', $enr) }}" class="btn btn-sm btn-outline-primary">Manage</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No enrollments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $enrollments->links() }}</div>
</div>
@endsection
