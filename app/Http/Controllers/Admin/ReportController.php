<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Instructor;
use App\Models\Payment;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $fromDate = $request->query('from_date', now()->startOfMonth()->toDateString());
        $toDate = $request->query('to_date', now()->toDateString());
        $reportType = $request->query('type', 'enrollments');

        $enrollments = Enrollment::with(['student', 'course', 'payments'])
            ->whereBetween('created_at', ["{$fromDate} 00:00:00", "{$toDate} 23:59:59"])
            ->latest()
            ->get();

        $coursesReport = Course::withCount([
            'enrollments as period_enrollments_count' => fn ($q) => $q->whereBetween('created_at', ["{$fromDate} 00:00:00", "{$toDate} 23:59:59"]),
            'enrollments as completed_count' => fn ($q) => $q->where('status', 'Completed'),
        ])->get();

        $instructorsReport = Instructor::withCount([
            'lessons as total_lessons' => fn ($q) => $q->whereBetween('lesson_date', [$fromDate, $toDate]),
            'lessons as completed_lessons' => fn ($q) => $q->whereBetween('lesson_date', [$fromDate, $toDate])->where('status', 'Completed'),
        ])->get();

        $vehiclesReport = Vehicle::withCount([
            'lessons as usage_count' => fn ($q) => $q->whereBetween('lesson_date', [$fromDate, $toDate]),
        ])->get();

        $paymentsReport = Payment::with(['enrollment.student', 'enrollment.course'])
            ->whereBetween('paid_on', [$fromDate, $toDate])
            ->orderByDesc('paid_on')
            ->get();

        $pendingBalances = Enrollment::with(['student', 'course', 'payments'])
            ->where('status', '!=', 'Cancelled')
            ->get()
            ->filter(fn (Enrollment $e) => $e->balance > 0);

        $completedEnrollments = Enrollment::with(['student', 'course'])
            ->where('status', 'Completed')
            ->whereBetween('updated_at', ["{$fromDate} 00:00:00", "{$toDate} 23:59:59"])
            ->get();

        $testResults = Enrollment::with(['student', 'course'])
            ->whereNotNull('test_date')
            ->whereBetween('test_date', [$fromDate, $toDate])
            ->get();

        return view('admin.reports.index', compact(
            'fromDate',
            'toDate',
            'reportType',
            'enrollments',
            'coursesReport',
            'instructorsReport',
            'vehiclesReport',
            'paymentsReport',
            'pendingBalances',
            'completedEnrollments',
            'testResults'
        ));
    }
}
