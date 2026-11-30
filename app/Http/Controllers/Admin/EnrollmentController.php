<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateEnrollmentStatusRequest;
use App\Models\Course;
use App\Models\Enrollment;
use App\Services\EnrollmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Enrollment::with(['student', 'course', 'payments']);

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('enrollment_no', 'like', "%{$search}%")
                  ->orWhereHas('student', function ($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        if ($courseId = $request->query('course_id')) {
            $query->where('course_id', $courseId);
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $enrollments = $query->latest()->paginate(10)->withQueryString();
        $courses = Course::orderBy('name')->get();

        return view('admin.enrollments.index', compact('enrollments', 'courses'));
    }

    public function show(Enrollment $enrollment): View
    {
        $enrollment->load(['student', 'course', 'lessons.instructor', 'lessons.vehicle', 'payments']);
        return view('admin.enrollments.show', compact('enrollment'));
    }

    public function updateStatus(
        UpdateEnrollmentStatusRequest $request,
        Enrollment $enrollment,
        EnrollmentService $service
    ): RedirectResponse {
        $service->updateStatusAndTest($enrollment, $request->validated());

        return redirect()
            ->route('admin.enrollments.show', $enrollment)
            ->with('success', 'Enrollment status, driving test, and licence details updated.');
    }
}
