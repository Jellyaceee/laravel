<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Assignment;
use App\Models\User;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index()
    {
        $grades = Grade::with('student','assignment')->get();
        return view('admin.grades.index', compact('grades'));
    }

    public function create()
    {
        $students = User::where('role','student')->get();
        $assignments = Assignment::all();
        return view('admin.grades.create', compact('students','assignments'));
    }

public function store(Request $request)
{
    $request->validate([
        'student_id' => 'required|exists:users,id',
        'assignment_id' => 'required|exists:assignments,id',
        'score' => 'required|numeric|min:0|max:100',
    ]);

    Grade::create($request->only('student_id','assignment_id','score'));

    return redirect()->route('grades.index')->with('success', 'Grade added successfully!');
}

    public function edit(Grade $grade)
    {
        $students = User::where('role','student')->get();
        $assignments = Assignment::all();
        return view('admin.grades.edit', compact('grade','students','assignments'));
    }

    public function update(Request $request, Grade $grade)
    {
        $grade->update($request->only('student_id','assignment_id','score'));
        return redirect()->route('grades.index')->with('success','Grade updated');
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();
        return redirect()->route('grades.index')->with('success','Grade deleted');
    }
}