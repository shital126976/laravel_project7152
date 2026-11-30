@extends('layouts.admin')
@section('title', 'Students')
@section('page_title', 'Student & Enrollment Directory')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.students.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Search (Name, Phone, Enrollment #)</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search...">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Filter by Course</label>
                <select name="course_id" class="form-select">
                    <option value="">All Courses</option>
                    @foreach($courses as $c)
                        <option value="{{ $c->id }}" @selected(request('course_id') == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Enrollment Status</label>
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    @foreach(['Pending', 'In Training', 'Test Scheduled', 'Completed', 'Cancelled'] as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
                <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <span class="fw-bold">Registered Students ({{ $students->total() }})</span>
        <a href="{{ route('admin.students.create') }}" class="btn btn-primary btn-sm">+ Register New Student</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Student</th>
                    <th>Phone & Email</th>
                    <th>Latest Enrollment</th>
                    <th>Course</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                    @php($latest = $student->latestEnrollment)
                    <tr>
                        <td class="fw-semibold">{{ $student->name }}<div class="small text-muted">{{ $student->licence_type }}</div></td>
                        <td>{{ $student->phone }}<div class="small text-muted">{{ $student->email }}</div></td>
                        <td>{{ $latest?->enrollment_no ?? '—' }}</td>
                        <td>{{ $latest?->course?->name ?? '—' }}</td>
                        <td>
                            @if($latest)
                                <span class="badge bg-info text-dark">{{ $latest->status }}</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.students.show', $student) }}" class="btn btn-outline-primary btn-sm">Profile</a>
                            <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
                            <button type="button" class="btn btn-outline-danger btn-sm"
                                    data-bs-toggle="modal" data-bs-target="#confirmDeleteModal"
                                    data-action="{{ route('admin.students.destroy', $student) }}"
                                    data-name="{{ $student->name }}">
                                Delete
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No student records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $students->links() }}</div>
</div>
@endsection
