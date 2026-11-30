<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Instructor;
use App\Models\Payment;
use App\Models\Student;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DsmsFeatureTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $staff;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->staff = User::factory()->create(['role' => 'staff']);
    }

    public function test_public_enrollment_creates_student_and_pending_enrollment(): void
    {
        $course = Course::create([
            'name' => 'LMV Basic',
            'vehicle_type' => 'Four-Wheeler',
            'duration_days' => 21,
            'fee' => 5000,
            'is_active' => true,
        ]);

        $response = $this->post(route('public.enroll.store'), [
            'name' => 'Karan Joshi',
            'dob' => '2002-04-10',
            'phone' => '9876543210',
            'email' => 'karan@example.com',
            'address' => '22 Race Course Ring Road, Rajkot',
            'course_id' => $course->id,
            'licence_type' => 'New Learner',
        ]);

        $response->assertRedirect(route('public.enroll'));
        $this->assertDatabaseHas('students', ['email' => 'karan@example.com']);
        $this->assertDatabaseHas('enrollments', [
            'course_id' => $course->id,
            'status' => 'Pending',
            'enrollment_no' => 'DSM-' . now()->format('Y') . '-001',
        ]);
    }

    public function test_public_enrollment_validation_rejects_underage_or_inactive_course(): void
    {
        $inactiveCourse = Course::create([
            'name' => 'Inactive Course',
            'vehicle_type' => 'Two-Wheeler',
            'duration_days' => 10,
            'fee' => 2000,
            'is_active' => false,
        ]);

        $response = $this->post(route('public.enroll.store'), [
            'name' => 'A',
            'dob' => now()->subYears(10)->toDateString(),
            'phone' => '123',
            'email' => 'invalid-email',
            'address' => 'Short',
            'course_id' => $inactiveCourse->id,
            'licence_type' => 'InvalidType',
        ]);

        $response->assertSessionHasErrors(['name', 'dob', 'phone', 'email', 'address', 'course_id', 'licence_type']);
    }

    public function test_admin_login_and_unauthorized_access_protection(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $this->post(route('login.post'), [
            'email' => $this->admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->actingAs($this->staff)
            ->get(route('admin.staff.index'))
            ->assertForbidden();

        $this->actingAs($this->staff)
            ->get(route('admin.courses.index'))
            ->assertForbidden();
    }

    public function test_student_course_instructor_vehicle_crud(): void
    {
        $this->actingAs($this->admin);

        $this->post(route('admin.courses.store'), [
            'name' => 'Car Mastery',
            'vehicle_type' => 'Four-Wheeler',
            'duration_days' => 20,
            'fee' => 6000,
            'description' => 'Full course',
            'is_active' => 1,
        ])->assertRedirect(route('admin.courses.index'));
        $course = Course::first();

        $this->post(route('admin.instructors.store'), [
            'name' => 'Instructor One',
            'phone' => '9999988888',
            'licence_no' => 'LIC-001',
            'status' => 'Active',
        ])->assertRedirect(route('admin.instructors.index'));

        $this->post(route('admin.vehicles.store'), [
            'reg_no' => 'GJ-03-AA-1111',
            'type' => 'Four-Wheeler',
            'status' => 'Available',
        ])->assertRedirect(route('admin.vehicles.index'));

        $this->post(route('admin.students.store'), [
            'name' => 'Neha Verma',
            'dob' => '2001-01-15',
            'phone' => '9123456789',
            'email' => 'neha@example.com',
            'address' => '101 Kalawad Road, Rajkot',
            'licence_type' => 'New Learner',
            'course_id' => $course->id,
        ])->assertRedirect();

        $student = Student::first();
        $this->put(route('admin.students.update', $student), [
            'name' => 'Neha Verma Updated',
            'dob' => '2001-01-15',
            'phone' => '9123456789',
            'email' => 'neha@example.com',
            'address' => '101 Kalawad Road, Rajkot',
            'licence_type' => 'Existing Learner',
        ])->assertRedirect(route('admin.students.show', $student));

        $this->assertDatabaseHas('students', ['name' => 'Neha Verma Updated']);
    }

    public function test_lesson_scheduling_prevents_instructor_and_vehicle_double_booking(): void
    {
        $this->actingAs($this->admin);

        $course = Course::create(['name' => 'Car', 'vehicle_type' => 'Four-Wheeler', 'duration_days' => 15, 'fee' => 4000, 'is_active' => true]);
        $s1 = Student::create(['name' => 'S1', 'dob' => '2000-01-01', 'email' => 's1@test.com', 'phone' => '9000000001', 'address' => 'Rajkot Gujarat', 'licence_type' => 'New Learner']);
        $s2 = Student::create(['name' => 'S2', 'dob' => '2000-01-02', 'email' => 's2@test.com', 'phone' => '9000000002', 'address' => 'Rajkot Gujarat', 'licence_type' => 'New Learner']);

        $e1 = Enrollment::create(['enrollment_no' => 'DSM-2026-001', 'student_id' => $s1->id, 'course_id' => $course->id, 'status' => 'In Training', 'total_fee' => 4000]);
        $e2 = Enrollment::create(['enrollment_no' => 'DSM-2026-002', 'student_id' => $s2->id, 'course_id' => $course->id, 'status' => 'In Training', 'total_fee' => 4000]);

        $inst1 = Instructor::create(['name' => 'Inst 1', 'phone' => '9111111111', 'licence_no' => 'L1', 'status' => 'Active']);
        $inst2 = Instructor::create(['name' => 'Inst 2', 'phone' => '9222222222', 'licence_no' => 'L2', 'status' => 'Active']);
        $veh1 = Vehicle::create(['reg_no' => 'GJ03-01', 'type' => 'Four-Wheeler', 'status' => 'Available']);
        $veh2 = Vehicle::create(['reg_no' => 'GJ03-02', 'type' => 'Four-Wheeler', 'status' => 'Available']);

        $this->post(route('admin.lessons.store'), [
            'enrollment_id' => $e1->id,
            'instructor_id' => $inst1->id,
            'vehicle_id' => $veh1->id,
            'lesson_date' => '2026-12-01',
            'start_time' => '09:00',
            'end_time' => '10:00',
            'status' => 'Scheduled',
        ])->assertRedirect(route('admin.lessons.index'));

        $this->post(route('admin.lessons.store'), [
            'enrollment_id' => $e2->id,
            'instructor_id' => $inst1->id,
            'vehicle_id' => $veh2->id,
            'lesson_date' => '2026-12-01',
            'start_time' => '09:30',
            'end_time' => '10:30',
            'status' => 'Scheduled',
        ])->assertSessionHasErrors(['instructor_id']);

        $this->post(route('admin.lessons.store'), [
            'enrollment_id' => $e2->id,
            'instructor_id' => $inst2->id,
            'vehicle_id' => $veh1->id,
            'lesson_date' => '2026-12-01',
            'start_time' => '09:30',
            'end_time' => '10:30',
            'status' => 'Scheduled',
        ])->assertSessionHasErrors(['vehicle_id']);
    }

    public function test_payment_validation_and_receipt_generation(): void
    {
        $this->actingAs($this->admin);

        $course = Course::create(['name' => 'Car', 'vehicle_type' => 'Four-Wheeler', 'duration_days' => 15, 'fee' => 5000, 'is_active' => true]);
        $student = Student::create(['name' => 'Pay Student', 'dob' => '2000-01-01', 'email' => 'pay@test.com', 'phone' => '9000000099', 'address' => 'Rajkot Gujarat', 'licence_type' => 'New Learner']);
        $enr = Enrollment::create(['enrollment_no' => 'DSM-2026-010', 'student_id' => $student->id, 'course_id' => $course->id, 'status' => 'In Training', 'total_fee' => 5000]);

        $this->post(route('admin.payments.store'), [
            'enrollment_id' => $enr->id,
            'amount' => 6000,
            'mode' => 'Cash',
            'paid_on' => today()->toDateString(),
        ])->assertSessionHasErrors(['amount']);

        $this->post(route('admin.payments.store'), [
            'enrollment_id' => $enr->id,
            'amount' => 3000,
            'mode' => 'UPI',
            'paid_on' => today()->toDateString(),
        ])->assertRedirect();

        $payment = Payment::first();
        $this->assertNotNull($payment);
        $this->get(route('admin.payments.receipt', $payment))
            ->assertOk()
            ->assertSee($payment->receipt_no)
            ->assertSee('2,000.00');
    }

    public function test_enrollment_status_transitions(): void
    {
        $this->actingAs($this->admin);

        $course = Course::create(['name' => 'Car', 'vehicle_type' => 'Four-Wheeler', 'duration_days' => 15, 'fee' => 5000, 'is_active' => true]);
        $student = Student::create(['name' => 'Flow Student', 'dob' => '2000-01-01', 'email' => 'flow@test.com', 'phone' => '9000000088', 'address' => 'Rajkot Gujarat', 'licence_type' => 'New Learner']);
        $enr = Enrollment::create(['enrollment_no' => 'DSM-2026-020', 'student_id' => $student->id, 'course_id' => $course->id, 'status' => 'Pending', 'total_fee' => 5000]);

        $this->patch(route('admin.enrollments.status', $enr), [
            'status' => 'Completed',
            'test_result' => 'Pass',
        ])->assertSessionHasErrors(['status']);

        $this->patch(route('admin.enrollments.status', $enr), ['status' => 'In Training'])->assertRedirect();
        $this->patch(route('admin.enrollments.status', $enr), ['status' => 'Test Scheduled', 'test_date' => '2026-12-10'])->assertRedirect();
        $this->patch(route('admin.enrollments.status', $enr), [
            'status' => 'Completed',
            'test_result' => 'Pass',
            'licence_number' => 'GJ03-998877',
            'licence_status' => 'Permanent Issued',
        ])->assertRedirect();

        $this->assertDatabaseHas('enrollments', ['id' => $enr->id, 'status' => 'Completed']);
    }
}
