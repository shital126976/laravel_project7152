<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentRequest;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Payment::with(['enrollment.student', 'enrollment.course']);

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('receipt_no', 'like', "%{$search}%")
                  ->orWhereHas('enrollment', function ($eq) use ($search) {
                      $eq->where('enrollment_no', 'like', "%{$search}%")
                         ->orWhereHas('student', fn ($sq) => $sq->where('name', 'like', "%{$search}%"));
                  });
            });
        }

        if ($mode = $request->query('mode')) {
            $query->where('mode', $mode);
        }

        $payments = $query->latest('paid_on')->latest('id')->paginate(12)->withQueryString();
        return view('admin.payments.index', compact('payments'));
    }

    public function create(Request $request): View
    {
        $enrollments = Enrollment::with(['student', 'course', 'payments'])
            ->where('status', '!=', 'Cancelled')
            ->orderByDesc('id')
            ->get()
            ->filter(fn (Enrollment $e) => $e->balance > 0);

        $selectedEnrollmentId = $request->query('enrollment_id');
        return view('admin.payments.create', compact('enrollments', 'selectedEnrollmentId'));
    }

    public function store(PaymentRequest $request, PaymentService $service): RedirectResponse
    {
        $payment = $service->recordPayment($request->validated());

        return redirect()
            ->route('admin.payments.receipt', $payment)
            ->with('success', "Payment recorded! Receipt #{$payment->receipt_no} generated.");
    }

    public function receipt(Payment $payment): View
    {
        $payment->load(['enrollment.student', 'enrollment.course', 'enrollment.payments']);
        return view('admin.payments.receipt', compact('payment'));
    }
}
