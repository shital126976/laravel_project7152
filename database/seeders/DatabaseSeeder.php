<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Instructor;
use App\Models\Lesson;
use App\Models\Payment;
use App\Models\Student;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@dsms.test'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('Admin@12345'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'staff@dsms.test'],
            [
                'name' => 'Front Desk Coordinator',
                'password' => Hash::make('Staff@12345'),
                'role' => 'staff',
            ]
        );

        $course1 = Course::updateOrCreate(
            ['name' => 'Two-Wheeler Basic Gearless & Geared'],
            [
                'vehicle_type' => 'Two-Wheeler',
                'duration_days' => 15,
                'fee' => 2500.00,
                'description' => '15-day balance, traffic rules, and RTO 8-track training for scooters and motorcycles.',
                'is_active' => true,
            ]
        );

        $course2 = Course::updateOrCreate(
            ['name' => 'Four-Wheeler LMV Foundation (21 Days)'],
            [
                'vehicle_type' => 'Four-Wheeler',
                'duration_days' => 21,
                'fee' => 5500.00,
                'description' => 'Complete light motor vehicle practical training on dual-control hatchbacks with RTO test prep.',
                'is_active' => true,
            ]
        );

        $course3 = Course::updateOrCreate(
            ['name' => 'Four-Wheeler Intensive Defensive Driving'],
            [
                'vehicle_type' => 'Four-Wheeler',
                'duration_days' => 30,
                'fee' => 7500.00,
                'description' => 'Extended city traffic, highway cruising, reverse parking, and gradient control program.',
                'is_active' => true,
            ]
        );

        $inst1 = Instructor::updateOrCreate(
            ['licence_no' => 'GJ03-INST-2018-001'],
            ['name' => 'Rajeshbhai Solanki', 'phone' => '9825011111', 'status' => 'Active']
        );

        Instructor::updateOrCreate(
            ['licence_no' => 'GJ03-INST-2020-002'],
            ['name' => 'Maheshbhai Jadeja', 'phone' => '9825022222', 'status' => 'Active']
        );

        Instructor::updateOrCreate(
            ['licence_no' => 'GJ03-INST-2021-003'],
            ['name' => 'Kiranbhai Mehta', 'phone' => '9825033333', 'status' => 'On Leave']
        );

        $veh1 = Vehicle::updateOrCreate(
            ['reg_no' => 'GJ-03-DS-1001'],
            ['type' => 'Four-Wheeler', 'status' => 'Available']
        );

        Vehicle::updateOrCreate(
            ['reg_no' => 'GJ-03-DS-2002'],
            ['type' => 'Two-Wheeler', 'status' => 'Available']
        );

        Vehicle::updateOrCreate(
            ['reg_no' => 'GJ-03-DS-3003'],
            ['type' => 'Four-Wheeler', 'status' => 'Under Service']
        );

        $student1 = Student::updateOrCreate(
            ['email' => 'rohan.sharma@example.com'],
            [
                'name' => 'Rohan Sharma',
                'dob' => '2003-05-14',
                'phone' => '9898012345',
                'address' => '14 University Road, Rajkot, Gujarat',
                'licence_type' => 'Existing Learner',
            ]
        );

        $student2 = Student::updateOrCreate(
            ['email' => 'priya.nair@example.com'],
            [
                'name' => 'Priya Nair',
                'dob' => '2004-09-22',
                'phone' => '9898067890',
                'address' => '45 Amin Marg, Rajkot, Gujarat',
                'licence_type' => 'New Learner',
            ]
        );

        $year = now()->format('Y');

        $enr1 = Enrollment::updateOrCreate(
            ['enrollment_no' => "DSM-{$year}-001"],
            [
                'student_id' => $student1->id,
                'course_id' => $course2->id,
                'status' => 'In Training',
                'total_fee' => $course2->fee,
                'licence_status' => 'Learner Issued',
            ]
        );

        Enrollment::updateOrCreate(
            ['enrollment_no' => "DSM-{$year}-002"],
            [
                'student_id' => $student2->id,
                'course_id' => $course1->id,
                'status' => 'Pending',
                'total_fee' => $course1->fee,
                'licence_status' => 'Not Applied',
            ]
        );

        Lesson::firstOrCreate(
            [
                'enrollment_id' => $enr1->id,
                'lesson_date' => today()->toDateString(),
                'start_time' => '08:00:00',
            ],
            [
                'instructor_id' => $inst1->id,
                'vehicle_id' => $veh1->id,
                'end_time' => '09:00:00',
                'status' => 'Scheduled',
            ]
        );

        Payment::firstOrCreate(
            ['receipt_no' => "RCP-{$year}-0001"],
            [
                'enrollment_id' => $enr1->id,
                'amount' => 3000.00,
                'mode' => 'UPI',
                'paid_on' => today()->toDateString(),
            ]
        );
    }
}
