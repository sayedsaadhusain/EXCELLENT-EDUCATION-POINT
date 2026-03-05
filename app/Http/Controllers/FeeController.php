<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Fee;

class FeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Fee::with('student');

        if ($request->filled('search')) {
            $query->whereHas('student', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        $fees = $query->latest('transaction_date')->get();

        $totalCollected = \App\Models\Fee::sum('amount_paid');
        $totalPendingRaw = \App\Models\Fee::sum('total_amount') - $totalCollected;
        $totalPending = $totalPendingRaw > 0 ? $totalPendingRaw : 0;
        $pendingStudentsCount = \App\Models\Fee::whereColumn('total_amount', '>', 'amount_paid')->distinct('student_id')->count('student_id');

        return view('fees', compact('fees', 'totalCollected', 'totalPending', 'pendingStudentsCount'));
    }

    public function create()
    {
        $students = \App\Models\Student::all();
        return view('fees.create', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'amount_paid' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'transaction_type' => 'required|string|max:255',
            'transaction_date' => 'required|date',
        ]);
        
        $validated['status'] = $validated['amount_paid'] >= $validated['total_amount'] ? 'Paid' : 'Pending';

        Fee::create($validated);

        return redirect('/fees')->with('success', 'Fee entry added successfully.');
    }

    public function edit(Fee $fee)
    {
        $students = \App\Models\Student::all();
        return view('fees.edit', compact('fee', 'students'));
    }

    public function update(Request $request, Fee $fee)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'amount_paid' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'transaction_type' => 'required|string|max:255',
            'transaction_date' => 'required|date',
        ]);
        
        $validated['status'] = $validated['amount_paid'] >= $validated['total_amount'] ? 'Paid' : 'Pending';

        $fee->update($validated);

        return redirect('/fees')->with('success', 'Fee entry updated successfully.');
    }

    public function destroy(Fee $fee)
    {
        $fee->delete();
        return redirect('/fees')->with('success', 'Fee entry deleted successfully.');
    }
}
