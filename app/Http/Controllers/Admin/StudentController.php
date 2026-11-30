<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Course;
use App\Models\Student;
use App\Services\EnrollmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Student::with(['latestEnrollment.course', 'enrollments']);

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhereHas('enrollments', fn ($eq) => $eq->where('enrollment_no', 'like', "%{$search}%"));
            });
        }

        if ($courseId = $request->query('course_id')) {
            $query->whereHas('enrollments', fn ($eq) => $eq->where('course_id', $courseId));
        }

        if ($status = $request->query('status')) {
            $query->whereHas('enrollments', fn ($eq) => $eq->where('status', $status));
        }

        $students = $query->latest()->paginate(10)->withQueryString();
        $courses = Course::orderBy('name')->get();

        return view('admin.students.index', compact('students', 'courses'));
    }

    public function create(): View
    {
        $courses = Course::active()->orderBy('name')->get();
        return view('admin.students.create', compact('courses'));
    }

    public function store(StoreStudentRequest $request, EnrollmentService $service): RedirectResponse
    {
        $enrollment = $service->createPublicOrAdminEnrollment($request->validated());

        return redirect()
            ->route('admin.students.show', $enrollment->student_id)
            ->with('success', "Student registered with Enrollment #{$enrollment->enrollment_no}.");
    }

    public function show(Student $student): View
    {
        $student->load([
            'enrollments.course',
            'enrollments.lessons.instructor',
            'enrollments.lessons.vehicle',
            'enrollments.payments',
        ]);

        return view('admin.students.show', compact('student'));
    }

    public function edit(Student $student): View
    {
        return view('admin.students.edit', compact('student'));
    }

    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        $student->update($request->validated());

        return redirect()
            ->route('admin.students.show', $student)
            ->with('success', 'Student profile updated successfully.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Student and associated records deleted.');
    }
}
