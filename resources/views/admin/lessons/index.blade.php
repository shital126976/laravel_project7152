@extends('layouts.admin')
@section('title', 'Lessons')
@section('page_title', 'Practical Lesson Scheduling')

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Student / Enrollment #</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Date</label>
                <input type="date" name="date" value="{{ request('date') }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Instructor</label>
                <select name="instructor_id" class="form-select">
                    <option value="">All Instructors</option>
                    @foreach($instructors as $inst)
                        <option value="{{ $inst->id }}" @selected(request('instructor_id') == $inst->id)>{{ $inst->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Vehicle</label>
                <select name="vehicle_id" class="form-select">
                    <option value="">All Vehicles</option>
                    @foreach($vehicles as $v)
                        <option value="{{ $v->id }}" @selected(request('vehicle_id') == $v->id)>{{ $v->reg_no }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-primary w-100">Filter</button>
                <a href="{{ route('admin.lessons.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <span class="fw-bold">Scheduled Lessons</span>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.lessons.schedule', ['view' => 'daily']) }}" class="btn btn-outline-dark btn-sm">Daily View</a>
            <a href="{{ route('admin.lessons.schedule', ['view' => 'weekly']) }}" class="btn btn-outline-dark btn-sm">Weekly View</a>
            <a href="{{ route('admin.lessons.create') }}" class="btn btn-primary btn-sm">+ Schedule New Lesson</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Date & Time</th><th>Enrollment & Student</th><th>Instructor</th><th>Vehicle</th><th>Status</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                @forelse($lessons as $lesson)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $lesson->lesson_date->format('d M Y') }}</div>
                            <small class="text-muted">{{ \Carbon\Carbon::parse($lesson->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($lesson->end_time)->format('h:i A') }}</small>
                        </td>
                        <td>{{ $lesson->enrollment->student->name }}<div class="small text-muted">{{ $lesson->enrollment->enrollment_no }}</div></td>
                        <td>{{ $lesson->instructor->name }}</td>
                        <td>{{ $lesson->vehicle->reg_no }} ({{ $lesson->vehicle->type }})</td>
                        <td><span class="badge bg-{{ $lesson->status === 'Completed' ? 'success' : ($lesson->status === 'Missed' ? 'danger' : 'primary') }}">{{ $lesson->status }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.lessons.edit', $lesson) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" data-action="{{ route('admin.lessons.destroy', $lesson) }}" data-name="lesson on {{ $lesson->lesson_date->format('d M Y') }}">Cancel</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No lessons scheduled matching your filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $lessons->links() }}</div>
</div>
@endsection
