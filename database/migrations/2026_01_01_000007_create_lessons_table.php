<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained('enrollments')->cascadeOnDelete();
            $table->foreignId('instructor_id')->constrained('instructors')->restrictOnDelete();
            $table->foreignId('vehicle_id')->constrained('vehicles')->restrictOnDelete();
            $table->date('lesson_date')->index();
            $table->time('start_time');
            $table->time('end_time');
            $table->enum('status', ['Scheduled', 'Completed', 'Missed'])->default('Scheduled')->index();
            $table->timestamps();

            $table->index(['instructor_id', 'lesson_date', 'start_time', 'end_time'], 'idx_instructor_slot');
            $table->index(['vehicle_id', 'lesson_date', 'start_time', 'end_time'], 'idx_vehicle_slot');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
