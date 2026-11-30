@extends('layouts.admin')
@section('title', $instructor->name)
@section('page_title', 'Instructor Details & Availability')

@section('content')
<div class="card border-0 shadow-sm p-4 mb-4">
    <h4 class="fw-bold">{{ $instructor->name }} <span class="badge bg-{{ $instructor->status === 'Active' ? 'success' : 'warning text-dark' }} fs-6 ms-2">{{ $instructor->status }}</span></h4>
    <p class="mb-0 text-muted">Phone: {{ $instructor->phone }} | Driving Licence #: <strong>{{ $instructor->licence_no }}</strong></p>
</div>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold">Assigned Lesson History & Upcoming Slots</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>Date</th><th>Time Slot</th><th>Student</th><th>Vehicle</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($instructor->lessons as $lesson)
                    <tr>
                        <td>{{ $lesson->lesson_date->format('d M Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($lesson->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($lesson->end_time)->format('H:i') }}</td>
                        <td>{{ $lesson->enrollment->student->name }} ({{ $lesson->enrollment->enrollment_no }})</td>
                        <td>{{ $lesson->vehicle->reg_no }}</td>
                        <td>{{ $lesson->status }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">No lessons assigned yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
