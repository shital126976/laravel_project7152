@extends('layouts.admin')
@section('title', 'Receipt ' . $payment->receipt_no)
@section('page_title', 'Fee Payment Receipt')

@section('content')
<div class="mb-3 no-print">
    <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer me-2"></i>Print Receipt</button>
    <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary">Back to Payments</a>
</div>

<div class="card border-0 shadow-sm col-lg-8 mx-auto p-4">
    <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
        <div>
            <h3 class="fw-bold text-primary mb-1">APEX DRIVING SCHOOL</h3>
            <div class="small text-muted">102 Kalawad Road, Rajkot, Gujarat 360005 | Phone: +91 98765 43210</div>
            <div class="small text-muted">RTO Approved Motor Training Institute</div>
        </div>
        <div class="text-end">
            <span class="badge bg-success fs-6 mb-1">OFFICIAL RECEIPT</span>
            <div class="fw-bold">{{ $payment->receipt_no }}</div>
            <div class="small text-muted">Date: {{ $payment->paid_on->format('d M Y') }}</div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6">
            <div class="small text-muted">RECEIVED FROM</div>
            <div class="fw-bold fs-5">{{ $payment->enrollment->student->name }}</div>
            <div class="small">{{ $payment->enrollment->student->phone }}</div>
            <div class="small text-muted">{{ $payment->enrollment->student->address }}</div>
        </div>
        <div class="col-sm-6 text-sm-end">
            <div class="small text-muted">ENROLLMENT DETAILS</div>
            <div class="fw-bold">{{ $payment->enrollment->enrollment_no }}</div>
            <div class="small">Course: {{ $payment->enrollment->course->name }}</div>
            <div class="small">Payment Mode: <strong>{{ $payment->mode }}</strong></div>
        </div>
    </div>

    <table class="table table-bordered mb-4">
        <thead class="table-light">
            <tr><th>Description</th><th class="text-end">Amount (₹)</th></tr>
        </thead>
        <tbody>
            <tr>
                <td>Tuition & Practical Driving Training Fee ({{ $payment->enrollment->course->name }})</td>
                <td class="text-end fw-bold">₹{{ number_format($payment->amount, 2) }}</td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <th>Total Course Fee</th>
                <td class="text-end">₹{{ number_format($payment->enrollment->total_fee, 2) }}</td>
            </tr>
            <tr>
                <th>Total Paid to Date</th>
                <td class="text-end text-success fw-semibold">₹{{ number_format($payment->enrollment->amount_paid, 2) }}</td>
            </tr>
            <tr class="table-warning">
                <th>Remaining Balance Due</th>
                <th class="text-end text-danger">₹{{ number_format($payment->enrollment->balance, 2) }}</th>
            </tr>
        </tfoot>
    </table>

    <div class="d-flex justify-content-between pt-4 mt-3 border-top small text-muted">
        <div>Computer-generated receipt.</div>
        <div class="text-end">Authorized Signatory<br><strong>Apex Driving School</strong></div>
    </div>
</div>
@endsection
