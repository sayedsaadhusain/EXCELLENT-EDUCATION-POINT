<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Student;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with('batch');

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        if ($request->filled('class_level')) {
            $query->where('class_level', $request->class_level);
        }

        if ($request->filled('fee_status')) {
            $query->where('fee_status', $request->fee_status);
        }

        $students = $query->get();
        
        $batches = \App\Models\Batch::all();
        $classLevels = \App\Models\Student::select('class_level')->distinct()->pluck('class_level');

        return view('students', compact('students', 'batches', 'classLevels'));
    }

    public function create()
    {
        $batches = \App\Models\Batch::all();
        return view('students.create', compact('batches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'class_level' => 'required|string|max:255',
            'batch_id' => 'required|exists:batches,id',
            'fee_status' => 'required|in:Paid,Pending',
        ]);

        Student::create($validated);

        return redirect('/students')->with('success', 'Student created successfully.');
    }

    public function edit(Student $student)
    {
        $batches = \App\Models\Batch::all();
        return view('students.edit', compact('student', 'batches'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'class_level' => 'required|string|max:255',
            'batch_id' => 'required|exists:batches,id',
            'fee_status' => 'required|in:Paid,Pending',
        ]);

        $student->update($validated);

        return redirect('/students')->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect('/students')->with('success', 'Student deleted successfully.');
    }
}
