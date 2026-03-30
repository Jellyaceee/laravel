<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Course;
use Illuminate\Http\Request;

class LessonController extends Controller
{

    public function index()
    {
        $lessons = Lesson::all();

        return view('admin.lessons.index', compact('lessons'));
    }

public function create()
{
    $courses = Course::all();
    return view('admin.lessons.create', compact('courses'));
}

public function store(Request $request)
{
    // Debug: check request first
    // dd($request->all());

    Lesson::create($request->only('course_id','title','content'));

    return redirect()->route('lessons.index')->with('success','Lesson added');
}

    public function edit(Lesson $lesson)
    {
        $courses = Course::all();

        return view('admin.lessons.edit', compact('lesson','courses'));
    }

    public function update(Request $request, Lesson $lesson)
    {

        $lesson->update([

            'course_id' => $request->course_id,
            'title' => $request->title,
            'content' => $request->content

        ]);

        return redirect()->route('lessons.index');

    }

    public function destroy(Lesson $lesson)
    {

        $lesson->delete();

        return redirect()->route('lessons.index');

    }

}