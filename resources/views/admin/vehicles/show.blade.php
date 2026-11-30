@extends('layouts.admin')
@section('title', $vehicle->reg_no)
@section('page_title', 'Vehicle Lesson History')

@section('content')
<div class="card border-0 shadow-sm p-4 mb-4">
    <h4 class="fw-bold">{{ $vehicle->reg_no }} <span class="badge bg-{{ $vehicle->status === 'Available' ? 'success' : 'danger' }} ms-2">{{ $vehicle->status }}</span></h4>
    <p class="mb-0 text-muted">Category: {{ $vehicle->type }}</p>
</div>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>Date</th><th>Time Slot</th><th>Student</th><th>Instructor</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($vehicle->lessons as $lesson)
                    <tr>
                        <td>{{ $lesson->lesson_date->format('d M Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($lesson->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($lesson->end_time)->format('H:i') }}</td>
                        <td>{{ $lesson->enrollment->student->name }}</td>
                        <td>{{ $lesson->instructor->name }}</td>
                        <td>{{ $lesson->status }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">No lessons logged on this vehicle.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
