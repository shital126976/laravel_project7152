<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EnrollmentService
{
    public function generateEnrollmentNumber(): string
    {
        $year = now()->format('Y');
        $prefix = "DSM-{$year}-";

        $lastEnrollment = Enrollment::where('enrollment_no', 'like', "{$prefix}%")
            ->lockForUpdate()
            ->orderByDesc('id')
            ->first();

        $nextNumber = 1;
        if ($lastEnrollment) {
            $parts = explode('-', $lastEnrollment->enrollment_no);
            $nextNumber = ((int) end($parts)) + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }

    public function createPublicOrAdminEnrollment(array $data): Enrollment
    {
        return DB::transaction(function () use ($data) {
            $course = Course::findOrFail($data['course_id']);

            $student = Student::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'dob' => $data['dob'],
                    'phone' => $data['phone'],
                    'address' => $data['address'],
                    'licence_type' => $data['licence_type'],
                ]
            );

            return Enrollment::create([
                'enrollment_no' => $this->generateEnrollmentNumber(),
                'student_id' => $student->id,
                'course_id' => $course->id,
                'status' => 'Pending',
                'total_fee' => $course->fee,
                'admin_remarks' => $data['admin_remarks'] ?? null,
                'licence_status' => $data['licence_type'] === 'Existing Learner'
                    ? 'Learner Issued'
                    : ($data['licence_type'] === 'Permanent' ? 'Permanent Issued' : 'Not Applied'),
            ]);
        });
    }

    public function updateStatusAndTest(Enrollment $enrollment, array $data): Enrollment
    {
        if ($enrollment->isClosed() && $data['status'] !== $enrollment->status) {
            throw ValidationException::withMessages([
                'status' => "Enrollment {$enrollment->enrollment_no} is already {$enrollment->status} and cannot be reopened.",
            ]);
        }

        $allowed = $enrollment->allowedNextStatuses();
        if (!in_array($data['status'], $allowed, true)) {
            throw ValidationException::withMessages([
                'status' => "Invalid transition from {$enrollment->status} to {$data['status']}.",
            ]);
        }

        if ($data['status'] === 'Test Scheduled' && empty($data['test_date']) && empty($enrollment->test_date)) {
            throw ValidationException::withMessages([
                'test_date' => 'Test date is required when setting status to Test Scheduled.',
            ]);
        }

        if ($data['status'] === 'Completed' && ($data['test_result'] ?? $enrollment->test_result) !== 'Pass') {
            throw ValidationException::withMessages([
                'test_result' => 'Enrollment can only be marked Completed when Driving Test Result is Pass.',
            ]);
        }

        $enrollment->update([
            'status' => $data['status'],
            'admin_remarks' => $data['admin_remarks'] ?? $enrollment->admin_remarks,
            'test_date' => $data['test_date'] ?? $enrollment->test_date,
            'test_result' => $data['test_result'] ?? $enrollment->test_result,
            'test_remarks' => $data['test_remarks'] ?? $enrollment->test_remarks,
            'licence_number' => $data['licence_number'] ?? $enrollment->licence_number,
            'licence_issue_date' => $data['licence_issue_date'] ?? $enrollment->licence_issue_date,
            'licence_status' => $data['licence_status'] ?? $enrollment->licence_status,
        ]);

        return $enrollment->fresh();
    }
}
