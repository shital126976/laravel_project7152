<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\InstructorRequest;
use App\Models\Instructor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InstructorController extends Controller
{
    public function index(Request $request): View
    {
        $query = Instructor::withCount('lessons');

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('licence_no', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $instructors = $query->orderBy('name')->paginate(10)->withQueryString();
        return view('admin.instructors.index', compact('instructors'));
    }

    public function create(): View
    {
        return view('admin.instructors.create');
    }

    public function store(InstructorRequest $request): RedirectResponse
    {
        Instructor::create($request->validated());
        return redirect()->route('admin.instructors.index')->with('success', 'Instructor added successfully.');
    }

    public function show(Instructor $instructor): View
    {
        $instructor->load(['lessons' => fn ($q) => $q->with(['enrollment.student', 'vehicle'])->orderByDesc('lesson_date')->orderBy('start_time')]);
        $upcomingLessons = $instructor->lessons()->with(['enrollment.student', 'vehicle'])
            ->whereDate('lesson_date', '>=', today())
            ->where('status', 'Scheduled')
            ->orderBy('lesson_date')
            ->orderBy('start_time')
            ->get();

        return view('admin.instructors.show', compact('instructor', 'upcomingLessons'));
    }

    public function edit(Instructor $instructor): View
    {
        return view('admin.instructors.edit', compact('instructor'));
    }

    public function update(InstructorRequest $request, Instructor $instructor): RedirectResponse
    {
        $instructor->update($request->validated());
        return redirect()->route('admin.instructors.index')->with('success', 'Instructor updated successfully.');
    }

    public function destroy(Instructor $instructor): RedirectResponse
    {
        if ($instructor->lessons()->exists()) {
            return back()->with('error', 'Cannot delete instructor with assigned lesson history. Set status to On Leave instead.');
        }

        $instructor->delete();
        return redirect()->route('admin.instructors.index')->with('success', 'Instructor deleted successfully.');
    }
}
