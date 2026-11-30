<?php

use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\InstructorController;
use App\Http\Controllers\Admin\LessonController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Public Website Routes
Route::get('/', [PublicController::class, 'home'])->name('public.home');
Route::get('/about', [PublicController::class, 'about'])->name('public.about');
Route::get('/courses', [PublicController::class, 'courses'])->name('public.courses');
Route::get('/enroll', [PublicController::class, 'showEnroll'])->name('public.enroll');
Route::post('/enroll', [PublicController::class, 'storeEnroll'])->name('public.enroll.store');
Route::get('/contact', [PublicController::class, 'contact'])->name('public.contact');
Route::post('/contact', [PublicController::class, 'submitContact'])->name('public.contact.store');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Authenticated Admin & Staff Panel Routes
Route::middleware(['auth', 'role:admin,staff'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Students & Enrollments
    Route::resource('students', StudentController::class);
    Route::get('enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');
    Route::get('enrollments/{enrollment}', [EnrollmentController::class, 'show'])->name('enrollments.show');
    Route::patch('enrollments/{enrollment}/status', [EnrollmentController::class, 'updateStatus'])->name('enrollments.status');

    // Lesson Scheduling
    Route::get('lessons/schedule', [LessonController::class, 'schedule'])->name('lessons.schedule');
    Route::resource('lessons', LessonController::class)->except(['show']);

    // Fee Payments & Receipts
    Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('payments/create', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('payments/{payment}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');

    // Reports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');

    // Read-Only Views of Instructors & Vehicles for Staff
    Route::get('instructors', [InstructorController::class, 'index'])->name('instructors.index');
    Route::get('instructors/{instructor}', [InstructorController::class, 'show'])->whereNumber('instructor')->name('instructors.show');
    Route::get('vehicles', [VehicleController::class, 'index'])->name('vehicles.index');
    Route::get('vehicles/{vehicle}', [VehicleController::class, 'show'])->whereNumber('vehicle')->name('vehicles.show');

    // Administrator-Only Routes
    Route::middleware('role:admin')->group(function () {
        Route::resource('courses', CourseController::class)->except(['show']);
        Route::resource('instructors', InstructorController::class)->except(['index', 'show']);
        Route::resource('vehicles', VehicleController::class)->except(['index', 'show']);
        Route::resource('staff', StaffController::class)->except(['show']);
    });
});
