<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Student;
use App\Models\Attendance;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $studentCount = Student::count();
        $batchCount = Batch::count();
        $teacherCount = Batch::distinct('teacher_name')->count('teacher_name') ?? 1;
        
        $todayTotal = Attendance::whereDate('date', today())->count();
        $todayPresent = Attendance::whereDate('date', today())->where('status', 'Present')->count();
        $todayAttendance = $todayTotal > 0 ? round(($todayPresent / $todayTotal) * 100) : 0;
        
        $upcomingBatches = Batch::latest()->limit(5)->get();

        return view('dashboard', compact('studentCount', 'batchCount', 'teacherCount', 'todayAttendance', 'upcomingBatches'));
    }
}
