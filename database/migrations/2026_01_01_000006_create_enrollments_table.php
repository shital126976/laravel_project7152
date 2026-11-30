<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->string('enrollment_no', 25)->unique();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('courses')->restrictOnDelete();
            $table->enum('status', ['Pending', 'In Training', 'Test Scheduled', 'Completed', 'Cancelled'])
                  ->default('Pending')
                  ->index();
            $table->decimal('total_fee', 10, 2);
            $table->text('admin_remarks')->nullable();
            $table->date('test_date')->nullable();
            $table->enum('test_result', ['Pending', 'Pass', 'Fail'])->nullable();
            $table->text('test_remarks')->nullable();
            $table->string('licence_number', 50)->nullable();
            $table->date('licence_issue_date')->nullable();
            $table->enum('licence_status', ['Not Applied', 'Learner Issued', 'Test Passed', 'Permanent Issued'])
                  ->default('Not Applied');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
