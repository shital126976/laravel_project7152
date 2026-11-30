@extends('layouts.admin')
@section('title', 'Courses')
@section('page_title', 'Driving Courses Management')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <span class="fw-bold">All Driving Courses</span>
        <a href="{{ route('admin.courses.create') }}" class="btn btn-primary btn-sm">+ Add Course</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Course Name</th><th>Vehicle Type</th><th>Duration</th><th>Fee</th><th>Status</th><th>Enrollments</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                @foreach($courses as $course)
                    <tr>
                        <td class="fw-semibold">{{ $course->name }}</td>
                        <td>{{ $course->vehicle_type }}</td>
                        <td>{{ $course->duration_days }} Days</td>
                        <td class="fw-bold">₹{{ number_format($course->fee, 2) }}</td>
                        <td><span class="badge bg-{{ $course->is_active ? 'success' : 'secondary' }}">{{ $course->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td>{{ $course->enrollments_count }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" data-action="{{ route('admin.courses.destroy', $course) }}" data-name="{{ $course->name }}">Delete</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $courses->links() }}</div>
</div>
@endsection
