<?php

namespace App\Services;

use App\Models\Enrollment;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    public function generateReceiptNumber(): string
    {
        $year = now()->format('Y');
        $prefix = "RCP-{$year}-";

        $lastPayment = Payment::where('receipt_no', 'like', "{$prefix}%")
            ->lockForUpdate()
            ->orderByDesc('id')
            ->first();

        $next = 1;
        if ($lastPayment) {
            $parts = explode('-', $lastPayment->receipt_no);
            $next = ((int) end($parts)) + 1;
        }

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function recordPayment(array $data): Payment
    {
        return DB::transaction(function () use ($data) {
            $enrollment = Enrollment::lockForUpdate()->findOrFail($data['enrollment_id']);

            if ($enrollment->status === 'Cancelled') {
                throw ValidationException::withMessages([
                    'enrollment_id' => 'Cannot accept payments for a Cancelled enrollment.',
                ]);
            }

            $paid = (float) $enrollment->payments()->sum('amount');
            $balance = round((float) $enrollment->total_fee - $paid, 2);
            $amount = round((float) $data['amount'], 2);

            if ($balance <= 0) {
                throw ValidationException::withMessages([
                    'amount' => 'This enrollment has no outstanding balance remaining.',
                ]);
            }

            if ($amount > $balance) {
                throw ValidationException::withMessages([
                    'amount' => "Payment amount (₹{$amount}) cannot exceed the outstanding balance (₹{$balance}).",
                ]);
            }

            return Payment::create([
                'enrollment_id' => $enrollment->id,
                'receipt_no' => $this->generateReceiptNumber(),
                'amount' => $amount,
                'mode' => $data['mode'],
                'paid_on' => $data['paid_on'],
            ]);
        });
    }
}
