<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\LessonRequest;
use App\Models\Enrollment;
use App\Models\Instructor;
use App\Models\Lesson;
use App\Models\Vehicle;
use App\Services\LessonSchedulerService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LessonController extends Controller
{
    public function index(Request $request): View
    {
        $query = Lesson::with(['enrollment.student', 'enrollment.course', 'instructor', 'vehicle']);

        if ($search = trim((string) $request->query('search'))) {
            $query->whereHas('enrollment', function ($eq) use ($search) {
                $eq->where('enrollment_no', 'like', "%{$search}%")
                   ->orWhereHas('student', fn ($sq) => $sq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($date = $request->query('date')) {
            $query->whereDate('lesson_date', $date);
        }

        if ($instructorId = $request->query('instructor_id')) {
            $query->where('instructor_id', $instructorId);
        }

        if ($vehicleId = $request->query('vehicle_id')) {
            $query->where('vehicle_id', $vehicleId);
        }

        $lessons = $query->orderByDesc('lesson_date')->orderBy('start_time')->paginate(12)->withQueryString();
        $instructors = Instructor::orderBy('name')->get();
        $vehicles = Vehicle::orderBy('reg_no')->get();

        return view('admin.lessons.index', compact('lessons', 'instructors', 'vehicles'));
    }

    public function schedule(Request $request): View
    {
        $viewMode = $request->query('view', 'daily');
        $baseDate = $request->query('date') ? Carbon::parse($request->query('date')) : today();

        if ($viewMode === 'weekly') {
            $start = $baseDate->copy()->startOfWeek();
            $end = $baseDate->copy()->endOfWeek();
            $lessons = Lesson::with(['enrollment.student', 'instructor', 'vehicle'])
                ->whereBetween('lesson_date', [$start->toDateString(), $end->toDateString()])
                ->orderBy('lesson_date')
                ->orderBy('start_time')
                ->get();
        } else {
            $start = $baseDate->copy();
            $end = $baseDate->copy();
            $lessons = Lesson::with(['enrollment.student', 'instructor', 'vehicle'])
                ->whereDate('lesson_date', $baseDate->toDateString())
                ->orderBy('start_time')
                ->get();
        }

        return view('admin.lessons.schedule', compact('lessons', 'viewMode', 'baseDate', 'start', 'end'));
    }

    public function create(Request $request): View
    {
        $enrollments = Enrollment::with(['student', 'course'])
            ->whereIn('status', ['Pending', 'In Training', 'Test Scheduled'])
            ->orderByDesc('id')
            ->get();
        $instructors = Instructor::active()->orderBy('name')->get();
        $vehicles = Vehicle::available()->orderBy('reg_no')->get();
        $selectedEnrollmentId = $request->query('enrollment_id');

        return view('admin.lessons.create', compact('enrollments', 'instructors', 'vehicles', 'selectedEnrollmentId'));
    }

    public function store(LessonRequest $request, LessonSchedulerService $service): RedirectResponse
    {
        $service->saveLesson($request->validated());

        return redirect()
            ->route('admin.lessons.index')
            ->with('success', 'Practical driving lesson scheduled successfully.');
    }

    public function edit(Lesson $lesson): View
    {
        $enrollments = Enrollment::with(['student', 'course'])->orderByDesc('id')->get();
        $instructors = Instructor::active()->orWhere('id', $lesson->instructor_id)->orderBy('name')->get();
        $vehicles = Vehicle::available()->orWhere('id', $lesson->vehicle_id)->orderBy('reg_no')->get();

        return view('admin.lessons.edit', compact('lesson', 'enrollments', 'instructors', 'vehicles'));
    }

    public function update(LessonRequest $request, Lesson $lesson, LessonSchedulerService $service): RedirectResponse
    {
        $service->saveLesson($request->validated(), $lesson);

        return redirect()
            ->route('admin.lessons.index')
            ->with('success', 'Driving lesson updated successfully.');
    }

    public function destroy(Lesson $lesson): RedirectResponse
    {
        $lesson->delete();
        return redirect()->route('admin.lessons.index')->with('success', 'Lesson cancelled and removed.');
    }
}
