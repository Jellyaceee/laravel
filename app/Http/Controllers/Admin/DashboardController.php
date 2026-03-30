<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Assignment;
use App\Models\Grade;

class DashboardController extends Controller
{
    public function index()
    {
        $usersCount = User::count();
        $coursesCount = Course::count();
        $lessonsCount = Lesson::count();
        $assignmentsCount = Assignment::count();
        $gradesCount = Grade::count();

        return view('admin.dashboard', compact('usersCount','coursesCount','lessonsCount','assignmentsCount','gradesCount'));
    }
}