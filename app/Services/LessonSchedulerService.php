<?php

namespace App\Services;

use App\Models\Enrollment;
use App\Models\Instructor;
use App\Models\Lesson;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LessonSchedulerService
{
    public function saveLesson(array $data, ?Lesson $existingLesson = null): Lesson
    {
        return DB::transaction(function () use ($data, $existingLesson) {
            $enrollment = Enrollment::with('course')->findOrFail($data['enrollment_id']);
            $instructor = Instructor::findOrFail($data['instructor_id']);
            $vehicle = Vehicle::findOrFail($data['vehicle_id']);

            if ($enrollment->isClosed()) {
                throw ValidationException::withMessages([
                    'enrollment_id' => 'Cannot schedule lessons for a Completed or Cancelled enrollment.',
                ]);
            }

            if ($instructor->status !== 'Active') {
                throw ValidationException::withMessages([
                    'instructor_id' => "Instructor {$instructor->name} is currently {$instructor->status} and cannot be assigned.",
                ]);
            }

            if ($vehicle->status !== 'Available') {
                throw ValidationException::withMessages([
                    'vehicle_id' => "Vehicle {$vehicle->reg_no} is currently {$vehicle->status} and cannot be assigned.",
                ]);
            }

            if ($vehicle->type !== $enrollment->course->vehicle_type) {
                throw ValidationException::withMessages([
                    'vehicle_id' => "Vehicle type ({$vehicle->type}) does not match course requirement ({$enrollment->course->vehicle_type}).",
                ]);
            }

            $instructorConflict = Lesson::where('instructor_id', $instructor->id)
                ->whereDate('lesson_date', $data['lesson_date'])
                ->where('status', '!=', 'Missed')
                ->where('start_time', '<', $data['end_time'])
                ->where('end_time', '>', $data['start_time'])
                ->when($existingLesson, fn ($q) => $q->where('id', '!=', $existingLesson->id))
                ->lockForUpdate()
                ->exists();

            if ($instructorConflict) {
                throw ValidationException::withMessages([
                    'instructor_id' => "Scheduling conflict: Instructor {$instructor->name} already has a lesson booked during {$data['start_time']} - {$data['end_time']} on {$data['lesson_date']}.",
                ]);
            }

            $vehicleConflict = Lesson::where('vehicle_id', $vehicle->id)
                ->whereDate('lesson_date', $data['lesson_date'])
                ->where('status', '!=', 'Missed')
                ->where('start_time', '<', $data['end_time'])
                ->where('end_time', '>', $data['start_time'])
                ->when($existingLesson, fn ($q) => $q->where('id', '!=', $existingLesson->id))
                ->lockForUpdate()
                ->exists();

            if ($vehicleConflict) {
                throw ValidationException::withMessages([
                    'vehicle_id' => "Scheduling conflict: Vehicle {$vehicle->reg_no} is already assigned to another lesson during {$data['start_time']} - {$data['end_time']} on {$data['lesson_date']}.",
                ]);
            }

            if ($enrollment->status === 'Pending') {
                $enrollment->update(['status' => 'In Training']);
            }

            if ($existingLesson) {
                $existingLesson->update($data);
                return $existingLesson->fresh();
            }

            return Lesson::create($data);
        });
    }
}
