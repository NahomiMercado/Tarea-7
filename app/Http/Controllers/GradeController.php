<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function create()
    {
        return view('grades.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'activity_type' => 'required|string|max:255',
            'grade' => 'required|numeric',
            'activity_date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        Grade::create($request->all());

        return redirect()->route('subjects.show', $request->subject_id)
            ->with('success', 'Activity added successfully.');
    }

    public function edit(Grade $grade)
    {
        return view('grades.edit', compact('grade'));
    }

    public function update(Request $request, Grade $grade)
    {
        $request->validate([
            'activity_type' => 'required|string|max:255',
            'grade' => 'required|numeric',
            'activity_date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        $grade->update($request->all());

        return redirect()->route('subjects.show', $grade->subject_id)
            ->with('success', 'Activity updated successfully.');
    }

    public function destroy(Grade $grade)
    {
        $subjectId = $grade->subject_id;
        $grade->delete();

        return redirect()->route('subjects.show', $subjectId)
            ->with('success', 'Activity deleted successfully.');
    }
}