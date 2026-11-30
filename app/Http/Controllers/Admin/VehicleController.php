<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\VehicleRequest;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Vehicle::withCount('lessons');

        if ($search = trim((string) $request->query('search'))) {
            $query->where('reg_no', 'like', "%{$search}%");
        }

        if ($type = $request->query('type')) {
            $query->where('type', $type);
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $vehicles = $query->orderBy('reg_no')->paginate(10)->withQueryString();
        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function create(): View
    {
        return view('admin.vehicles.create');
    }

    public function store(VehicleRequest $request): RedirectResponse
    {
        Vehicle::create($request->validated());
        return redirect()->route('admin.vehicles.index')->with('success', 'Training vehicle added successfully.');
    }

    public function show(Vehicle $vehicle): View
    {
        $vehicle->load(['lessons' => fn ($q) => $q->with(['enrollment.student', 'instructor'])->orderByDesc('lesson_date')->orderBy('start_time')]);
        return view('admin.vehicles.show', compact('vehicle'));
    }

    public function edit(Vehicle $vehicle): View
    {
        return view('admin.vehicles.edit', compact('vehicle'));
    }

    public function update(VehicleRequest $request, Vehicle $vehicle): RedirectResponse
    {
        $vehicle->update($request->validated());
        return redirect()->route('admin.vehicles.index')->with('success', 'Training vehicle updated successfully.');
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        if ($vehicle->lessons()->exists()) {
            return back()->with('error', 'Cannot delete vehicle with recorded lesson history. Mark it Under Service instead.');
        }

        $vehicle->delete();
        return redirect()->route('admin.vehicles.index')->with('success', 'Vehicle deleted successfully.');
    }
}
