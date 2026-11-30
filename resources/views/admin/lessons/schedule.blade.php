@extends('layouts.admin')
@section('title', 'Schedule Calendar')
@section('page_title', ucfirst($viewMode) . ' Lesson Schedule')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
        <form method="GET" class="d-flex gap-2 align-items-center">
            <input type="hidden" name="view" value="{{ $viewMode }}">
            <input type="date" name="date" value="{{ $baseDate->toDateString() }}" class="form-control form-control-sm">
            <button class="btn btn-primary btn-sm">Go</button>
        </form>
        <div class="fw-semibold">
            Showing: {{ $start->format('d M Y') }} @if($viewMode === 'weekly') to {{ $end->format('d M Y') }} @endif
        </div>
        <div class="btn-group btn-group-sm">
            <a href="{{ route('admin.lessons.schedule', ['view' => 'daily', 'date' => $baseDate->toDateString()]) }}" class="btn btn-outline-primary {{ $viewMode === 'daily' ? 'active' : '' }}">Daily</a>
            <a href="{{ route('admin.lessons.schedule', ['view' => 'weekly', 'date' => $baseDate->toDateString()]) }}" class="btn btn-outline-primary {{ $viewMode === 'weekly' ? 'active' : '' }}">Weekly</a>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr><th>Date</th><th>Time Slot</th><th>Student</th><th>Instructor</th><th>Vehicle</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($lessons as $l)
                    <tr>
                        <td>{{ $l->lesson_date->format('D, d M Y') }}</td>
                        <td class="fw-semibold">{{ \Carbon\Carbon::parse($l->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($l->end_time)->format('h:i A') }}</td>
                        <td>{{ $l->enrollment->student->name }} ({{ $l->enrollment->enrollment_no }})</td>
                        <td>{{ $l->instructor->name }}</td>
                        <td>{{ $l->vehicle->reg_no }}</td>
                        <td><span class="badge bg-primary">{{ $l->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No lessons scheduled in this window.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
