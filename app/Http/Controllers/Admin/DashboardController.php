<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalStudents = Student::count();
        $totalEnrollments = Enrollment::count();
        $pendingEnrollments = Enrollment::where('status', 'Pending')->count();
        $studentsInTraining = Enrollment::where('status', 'In Training')->count();
        $testScheduled = Enrollment::where('status', 'Test Scheduled')->count();
        $completedEnrollments = Enrollment::where('status', 'Completed')->count();
        $todaysLessonsCount = Lesson::whereDate('lesson_date', today())->count();

        $totalFeesCollected = (float) Payment::sum('amount');
        $activeTotalFee = (float) Enrollment::where('status', '!=', 'Cancelled')->sum('total_fee');
        $pendingFees = max(0, round($activeTotalFee - $totalFeesCollected, 2));

        $courseStats = Course::withCount('enrollments')->orderBy('name')->get();
        $courseChartLabels = $courseStats->pluck('name')->values();
        $courseChartData = $courseStats->pluck('enrollments_count')->values();

        $statuses = ['Pending', 'In Training', 'Test Scheduled', 'Completed', 'Cancelled'];
        $statusCounts = collect($statuses)->map(
            fn (string $st) => Enrollment::where('status', $st)->count()
        )->values();

        $recentEnrollments = Enrollment::with(['student', 'course'])
            ->latest()
            ->take(6)
            ->get();

        $recentPayments = Payment::with(['enrollment.student'])
            ->latest('paid_on')
            ->latest('id')
            ->take(6)
            ->get();

        $todaysLessons = Lesson::with(['enrollment.student', 'instructor', 'vehicle'])
            ->whereDate('lesson_date', today())
            ->orderBy('start_time')
            ->get();

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalEnrollments',
            'pendingEnrollments',
            'studentsInTraining',
            'testScheduled',
            'completedEnrollments',
            'todaysLessonsCount',
            'totalFeesCollected',
            'pendingFees',
            'courseChartLabels',
            'courseChartData',
            'statuses',
            'statusCounts',
            'recentEnrollments',
            'recentPayments',
            'todaysLessons'
        ));
    }
}
