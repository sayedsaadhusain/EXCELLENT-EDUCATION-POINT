<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Batch;
use App\Models\Student;
use App\Models\Fee;
use App\Models\Attendance;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $batchA = Batch::create([
            'name' => 'Batch A - Class 10',
            'subject' => 'Mathematics',
            'class_level' => 'Class 10',
            'teacher_name' => 'Prof. John Doe',
            'schedule_time' => '4:00 PM - 6:00 PM',
            'schedule_days' => 'Mon, Wed, Fri',
            'type' => 'Morning',
        ]);

        $batchB = Batch::create([
            'name' => 'Batch B - Class 12',
            'subject' => 'Physics',
            'class_level' => 'Class 12',
            'teacher_name' => 'Sarah Smith',
            'schedule_time' => '6:00 PM - 8:00 PM',
            'schedule_days' => 'Tue, Thu, Sat',
            'type' => 'Evening',
        ]);

        $batchC = Batch::create([
            'name' => 'Batch C - Biology',
            'subject' => 'Biology',
            'class_level' => 'Class 11',
            'teacher_name' => 'Dr. A. Verma',
            'schedule_time' => '10:00 AM - 12:00 PM',
            'schedule_days' => 'Mon, Wed, Fri',
            'type' => 'Morning',
        ]);

        $student1 = Student::create([
            'name' => 'Arjun Sharma',
            'father_name' => 'Rajesh Sharma',
            'phone' => '+91 98765 43210',
            'class_level' => 'Class 12th',
            'batch_id' => $batchB->id,
            'fee_status' => 'Paid'
        ]);

        $student2 = Student::create([
            'name' => 'Priya Kapoor',
            'father_name' => 'Sunil Kapoor',
            'phone' => '+91 88223 11445',
            'class_level' => 'Class 11th',
            'batch_id' => $batchA->id,
            'fee_status' => 'Pending'
        ]);

        $student3 = Student::create([
            'name' => 'Rohan Das',
            'father_name' => 'Amit Das',
            'phone' => '+91 70012 33445',
            'class_level' => 'Class 12th',
            'batch_id' => $batchB->id,
            'fee_status' => 'Paid'
        ]);

        Fee::create([
            'student_id' => $student1->id,
            'amount_paid' => 2500,
            'total_amount' => 3000,
            'status' => 'Paid',
            'transaction_type' => 'JEE Advanced',
            'transaction_date' => now(),
        ]);

        Fee::create([
            'student_id' => $student2->id,
            'amount_paid' => 1200,
            'total_amount' => 4500,
            'status' => 'Pending',
            'transaction_type' => 'NEET Batch',
            'transaction_date' => now(),
        ]);

        Fee::create([
            'student_id' => $student3->id,
            'amount_paid' => 1500,
            'total_amount' => 1500,
            'status' => 'Paid',
            'transaction_type' => 'Foundation',
            'transaction_date' => now()->subDays(3),
        ]);

        Attendance::create([
            'student_id' => $student1->id,
            'date' => now()->toDateString(),
            'status' => 'Present',
        ]);
        
        Attendance::create([
            'student_id' => $student2->id,
            'date' => now()->toDateString(),
            'status' => 'Late',
        ]);
    }
}
