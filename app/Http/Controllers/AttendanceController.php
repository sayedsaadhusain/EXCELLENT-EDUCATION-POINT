<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Attendance;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('student')->get();
        return view('attendance', compact('attendances'));
    }

    public function store(Request $request)
    {
        $date = $request->input('attendance_date');
        $attendanceData = $request->input('attendance', []);

        foreach ($attendanceData as $studentId => $status) {
            Attendance::updateOrCreate(
                ['student_id' => $studentId, 'date' => $date],
                ['status' => $status == 'on' ? 'Present' : 'Absent']
            );
        }

        return redirect('/attendance')->with('success', 'Attendance marked successfully.');
    }
}
