<?php

namespace App\Http\Controllers;

use App\Http\Requests\PublicEnrollmentRequest;
use App\Models\Course;
use App\Services\EnrollmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $courses = Course::active()->orderBy('fee')->take(4)->get();
        return view('public.home', compact('courses'));
    }

    public function about(): View
    {
        return view('public.about');
    }

    public function courses(): View
    {
        $courses = Course::active()->orderBy('vehicle_type')->orderBy('fee')->get();
        return view('public.courses', compact('courses'));
    }

    public function showEnroll(Request $request): View
    {
        $courses = Course::active()->orderBy('name')->get();
        $selectedCourseId = $request->query('course');
        return view('public.enroll', compact('courses', 'selectedCourseId'));
    }

    public function storeEnroll(PublicEnrollmentRequest $request, EnrollmentService $service): RedirectResponse
    {
        $enrollment = $service->createPublicOrAdminEnrollment($request->validated());

        return redirect()
            ->route('public.enroll')
            ->with('enrollment_success', [
                'enrollment_no' => $enrollment->enrollment_no,
                'student_name' => $enrollment->student->name,
                'course_name' => $enrollment->course->name,
                'total_fee' => $enrollment->total_fee,
            ]);
    }

    public function contact(): View
    {
        return view('public.contact');
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:20'],
            'message' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        return back()->with('success', 'Thank you for contacting Apex Driving School. Our counselor will reach out shortly.');
    }
}
