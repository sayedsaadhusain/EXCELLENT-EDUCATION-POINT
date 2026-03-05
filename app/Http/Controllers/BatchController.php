<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Batch;

class BatchController extends Controller
{
    public function index(Request $request)
    {
        $query = Batch::query();

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('subject', 'like', '%' . $request->search . '%')
                  ->orWhere('teacher_name', 'like', '%' . $request->search . '%');
            });
        }

        $batches = $query->get();

        $activeBatchesCount = \App\Models\Batch::count();
        $totalStudentsCount = \App\Models\Student::count();
        $pendingFeesCount = \App\Models\Fee::whereColumn('total_amount', '>', 'amount_paid')->count();

        return view('batches', compact('batches', 'activeBatchesCount', 'totalStudentsCount', 'pendingFeesCount'));
    }

    public function create()
    {
        return view('batches.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'class_level' => 'required|string|max:255',
            'teacher_name' => 'required|string|max:255',
            'schedule_time' => 'required|string|max:255',
            'schedule_days' => 'required|string|max:255',
            'type' => 'nullable|string|max:255',
        ]);

        Batch::create($validated);

        return redirect('/batches')->with('success', 'Batch created successfully.');
    }

    public function edit(Batch $batch)
    {
        return view('batches.edit', compact('batch'));
    }

    public function update(Request $request, Batch $batch)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'class_level' => 'required|string|max:255',
            'teacher_name' => 'required|string|max:255',
            'schedule_time' => 'required|string|max:255',
            'schedule_days' => 'required|string|max:255',
            'type' => 'nullable|string|max:255',
        ]);

        $batch->update($validated);

        return redirect('/batches')->with('success', 'Batch updated successfully.');
    }

    public function destroy(Batch $batch)
    {
        $batch->delete();
        return redirect('/batches')->with('success', 'Batch deleted successfully.');
    }
}
