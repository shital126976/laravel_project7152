@extends('layouts.admin')
@section('title', $student->name)
@section('page_title', 'Student 360° Profile')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h4 class="fw-bold mb-1">{{ $student->name }}</h4>
            <div class="text-muted small">
                <i class="bi bi-telephone me-1"></i>{{ $student->phone }} &bull;
                <i class="bi bi-envelope ms-2 me-1"></i>{{ $student->email }} &bull;
                <i class="bi bi-calendar ms-2 me-1"></i>DOB: {{ $student->dob->format('d M Y') }} &bull;
                <span class="badge bg-secondary ms-2">{{ $student->licence_type }}</span>
            </div>
            <div class="small text-muted mt-1"><i class="bi bi-geo-alt me-1"></i>{{ $student->address }}</div>
        </div>
        <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-outline-primary btn-sm">Edit Personal Info</a>
    </div>
</div>

@foreach($student->enrollments as $enr)
    @php
        $latestLesson = $enr->lessons->sortByDesc('lesson_date')->first();
    @endphp
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
            <div>
                <span class="fw-bold text-primary fs-5">{{ $enr->enrollment_no }}</span>
                <span class="mx-2">—</span>
                <strong>{{ $enr->course->name }}</strong> ({{ $enr->course->vehicle_type }})
                <span class="badge bg-primary ms-2">{{ $enr->status }}</span>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.enrollments.show', $enr) }}" class="btn btn-sm btn-outline-dark">Manage Status & Test</a>
                @if(!$enr->isClosed())
                    <a href="{{ route('admin.lessons.create', ['enrollment_id' => $enr->id]) }}" class="btn btn-sm btn-outline-primary">+ Schedule Lesson</a>
                @endif
                @if($enr->balance > 0)
                    <a href="{{ route('admin.payments.create', ['enrollment_id' => $enr->id]) }}" class="btn btn-sm btn-success">+ Record Fee</a>
                @endif
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="p-3 bg-light rounded">
                        <div class="small text-muted">Total Fee / Paid / Balance</div>
                        <div class="fw-bold">₹{{ number_format($enr->total_fee, 2) }} / <span class="text-success">₹{{ number_format($enr->amount_paid, 2) }}</span></div>
                        <div class="small text-danger fw-semibold">Balance: ₹{{ number_format($enr->balance, 2) }}</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 bg-light rounded">
                        <div class="small text-muted">Assigned Instructor & Vehicle</div>
                        <div class="fw-semibold">{{ $latestLesson?->instructor?->name ?? 'Not assigned yet' }}</div>
                        <div class="small text-muted">{{ $latestLesson?->vehicle?->reg_no ?? '—' }}</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 bg-light rounded">
                        <div class="small text-muted">Driving Test Details</div>
                        <div class="fw-semibold">{{ $enr->test_date ? $enr->test_date->format('d M Y') : 'Not Scheduled' }}</div>
                        <div class="small">Result: <strong>{{ $enr->test_result ?? 'Pending' }}</strong></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 bg-light rounded">
                        <div class="small text-muted">Licence Status</div>
                        <div class="fw-semibold">{{ $enr->licence_status }}</div>
                        <div class="small text-muted">{{ $enr->licence_number ?? 'No Licence # yet' }}</div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-6">
                    <h6 class="fw-bold">Lesson History ({{ $enr->lessons->count() }})</h6>
                    <table class="table table-sm table-bordered">
                        <thead class="table-light"><tr><th>Date</th><th>Slot</th><th>Instructor</th><th>Vehicle</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($enr->lessons as $l)
                                <tr>
                                    <td>{{ $l->lesson_date->format('d M Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($l->start_time)->format('H:i') }}-{{ \Carbon\Carbon::parse($l->end_time)->format('H:i') }}</td>
                                    <td>{{ $l->instructor->name }}</td>
                                    <td>{{ $l->vehicle->reg_no }}</td>
                                    <td>{{ $l->status }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-muted text-center">No lessons recorded.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="col-lg-6">
                    <h6 class="fw-bold">Payment History ({{ $enr->payments->count() }})</h6>
                    <table class="table table-sm table-bordered">
                        <thead class="table-light"><tr><th>Receipt #</th><th>Date</th><th>Mode</th><th>Amount</th><th></th></tr></thead>
                        <tbody>
                            @forelse($enr->payments as $p)
                                <tr>
                                    <td>{{ $p->receipt_no }}</td>
                                    <td>{{ $p->paid_on->format('d M Y') }}</td>
                                    <td>{{ $p->mode }}</td>
                                    <td class="fw-semibold">₹{{ number_format($p->amount, 2) }}</td>
                                    <td><a href="{{ route('admin.payments.receipt', $p) }}" class="btn btn-xs btn-outline-primary py-0 px-2 small">Receipt</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-muted text-center">No payments recorded.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endforeach
@endsection
