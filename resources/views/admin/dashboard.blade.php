@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page_title', 'Administrative Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3 border-start border-4 border-primary">
            <div class="text-muted small fw-semibold">TOTAL STUDENTS</div>
            <div class="fs-3 fw-bold">{{ $totalStudents }}</div>
            <div class="small text-muted">Total Enrollments: <strong>{{ $totalEnrollments }}</strong></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3 border-start border-4 border-warning">
            <div class="text-muted small fw-semibold">PENDING ENROLLMENTS</div>
            <div class="fs-3 fw-bold text-warning">{{ $pendingEnrollments }}</div>
            <div class="small text-muted">In Training: <strong>{{ $studentsInTraining }}</strong></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3 border-start border-4 border-info">
            <div class="text-muted small fw-semibold">TEST SCHEDULED / COMPLETED</div>
            <div class="fs-3 fw-bold text-info">{{ $testScheduled }} <span class="fs-6 text-muted">/ {{ $completedEnrollments }}</span></div>
            <div class="small text-muted">Today's Lessons: <strong>{{ $todaysLessonsCount }}</strong></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3 border-start border-4 border-success">
            <div class="text-muted small fw-semibold">FEES COLLECTED</div>
            <div class="fs-3 fw-bold text-success">₹{{ number_format($totalFeesCollected, 2) }}</div>
            <div class="small text-danger">Pending Fees: <strong>₹{{ number_format($pendingFees, 2) }}</strong></div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Course-wise Enrollments</div>
            <div class="card-body">
                <canvas id="courseChart" height="140"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Enrollment Status Distribution</div>
            <div class="card-body">
                <canvas id="statusChart" height="140"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-bold"><i class="bi bi-calendar-day text-primary me-2"></i>Today's Lesson Schedule ({{ today()->format('d M Y') }})</span>
        <a href="{{ route('admin.lessons.create') }}" class="btn btn-primary btn-sm">+ Schedule Lesson</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Time Slot</th>
                    <th>Student & Enrollment</th>
                    <th>Instructor</th>
                    <th>Vehicle</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($todaysLessons as $lesson)
                    <tr>
                        <td class="fw-semibold">{{ \Carbon\Carbon::parse($lesson->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($lesson->end_time)->format('h:i A') }}</td>
                        <td>{{ $lesson->enrollment->student->name }} <span class="badge bg-light text-dark">{{ $lesson->enrollment->enrollment_no }}</span></td>
                        <td>{{ $lesson->instructor->name }}</td>
                        <td>{{ $lesson->vehicle->reg_no }} ({{ $lesson->vehicle->type }})</td>
                        <td><span class="badge bg-{{ $lesson->status === 'Completed' ? 'success' : ($lesson->status === 'Missed' ? 'danger' : 'primary') }}">{{ $lesson->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">No practical lessons scheduled for today.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold">Recent Enrollments</span>
                <a href="{{ route('admin.enrollments.index') }}" class="small">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Enrollment #</th><th>Student</th><th>Course</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse($recentEnrollments as $enr)
                            <tr>
                                <td><a href="{{ route('admin.enrollments.show', $enr) }}" class="fw-semibold">{{ $enr->enrollment_no }}</a></td>
                                <td>{{ $enr->student->name }}</td>
                                <td class="small">{{ $enr->course->name }}</td>
                                <td><span class="badge bg-secondary">{{ $enr->status }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">No enrollments yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold">Recent Fee Payments</span>
                <a href="{{ route('admin.payments.index') }}" class="small">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Receipt #</th><th>Student</th><th>Mode</th><th>Amount</th></tr>
                    </thead>
                    <tbody>
                        @forelse($recentPayments as $pay)
                            <tr>
                                <td><a href="{{ route('admin.payments.receipt', $pay) }}" class="fw-semibold">{{ $pay->receipt_no }}</a></td>
                                <td>{{ $pay->enrollment->student->name }}</td>
                                <td>{{ $pay->mode }}</td>
                                <td class="fw-bold text-success">₹{{ number_format($pay->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">No payments recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('courseChart'), {
        type: 'bar',
        data: {
            labels: @json($courseChartLabels),
            datasets: [{
                label: 'Enrollments',
                data: @json($courseChartData),
                backgroundColor: '#1a3f63',
                borderRadius: 6
            }]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: @json($statuses),
            datasets: [{
                data: @json($statusCounts),
                backgroundColor: ['#f59e0b', '#0d6efd', '#0dcaf0', '#198754', '#dc3545']
            }]
        },
        options: { responsive: true }
    });
</script>
@endpush
