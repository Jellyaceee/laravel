<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Lesson;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    // List all assignments
    public function index()
    {
        $assignments = Assignment::with('lesson.course')->get(); // eager load lesson & course
        return view('admin.assignments.index', compact('assignments'));
    }

    // Show create form
    public function create()
    {
        $lessons = Lesson::with('course')->get(); // eager load course for dropdown
        return view('admin.assignments.create', compact('lessons'));
    }

    // Store new assignment
    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'lesson_id' => 'required|exists:lessons,id',
            'title' => 'required|string|max:255',
            'instructions' => 'required|string',
            'deadline' => 'required|date',
        ]);

        try {
            // Get lesson to assign course_id
            $lesson = Lesson::findOrFail($request->lesson_id);

            Assignment::create([
                'lesson_id' => $lesson->id,
                'course_id' => $lesson->course_id, // automatically set from lesson
                'title' => $request->title,
                'instructions' => $request->instructions,
                'deadline' => $request->deadline,
            ]);

            return redirect()->route('assignments.index')
                             ->with('success', 'Assignment added successfully!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to save assignment: ' . $e->getMessage());
        }
    }

    // Show edit form
    public function edit(Assignment $assignment)
    {
        $lessons = Lesson::with('course')->get(); // eager load course for dropdown
        return view('admin.assignments.edit', compact('assignment','lessons'));
    }

    // Update assignment
    public function update(Request $request, Assignment $assignment)
    {
        // Validate input
        $request->validate([
            'lesson_id' => 'required|exists:lessons,id',
            'title' => 'required|string|max:255',
            'instructions' => 'required|string',
            'deadline' => 'required|date',
        ]);

        $lesson = Lesson::findOrFail($request->lesson_id);

        $assignment->update([
            'lesson_id' => $lesson->id,
            'course_id' => $lesson->course_id,
            'title' => $request->title,
            'instructions' => $request->instructions,
            'deadline' => $request->deadline,
        ]);

        return redirect()->route('assignments.index')->with('success','Assignment updated');
    }

    // Delete assignment
    public function destroy(Assignment $assignment)
    {
        $assignment->delete();
        return redirect()->route('assignments.index')->with('success','Assignment deleted');
    }
}