@extends('layouts.admin')
@section('title', 'Fee Payments')
@section('page_title', 'Fee Payments & Receipts')

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-5"><input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search Receipt #, Enrollment #, or Student Name..."></div>
            <div class="col-md-3">
                <select name="mode" class="form-select">
                    <option value="">All Payment Modes</option>
                    @foreach(['Cash', 'UPI', 'Card', 'Bank Transfer'] as $m)
                        <option value="{{ $m }}" @selected(request('mode') === $m)>{{ $m }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Search</button></div>
            <div class="col-md-2"><a href="{{ route('admin.payments.create') }}" class="btn btn-success w-100">+ Record Payment</a></div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Receipt #</th><th>Date</th><th>Enrollment #</th><th>Student</th><th>Mode</th><th>Amount</th><th class="text-end">Receipt</th></tr>
            </thead>
            <tbody>
                @forelse($payments as $pay)
                    <tr>
                        <td class="fw-bold text-primary">{{ $pay->receipt_no }}</td>
                        <td>{{ $pay->paid_on->format('d M Y') }}</td>
                        <td>{{ $pay->enrollment->enrollment_no }}</td>
                        <td>{{ $pay->enrollment->student->name }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $pay->mode }}</span></td>
                        <td class="fw-bold text-success">₹{{ number_format($pay->amount, 2) }}</td>
                        <td class="text-end"><a href="{{ route('admin.payments.receipt', $pay) }}" class="btn btn-sm btn-outline-dark">View / Print</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No payments recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $payments->links() }}</div>
</div>
@endsection
