@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
<h1>Admin Dashboard</h1>
<div class="row g-3">
    <div class="col-md-2">
        <div class="card text-bg-primary p-3">
            <h5>Users</h5>
            <h3>{{ $usersCount }}</h3>
            <a href="{{ route('users.index') }}" class="btn btn-light btn-sm mt-2">Manage</a>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card text-bg-success p-3">
            <h5>Courses</h5>
            <h3>{{ $coursesCount }}</h3>
            <a href="{{ route('courses.index') }}" class="btn btn-light btn-sm mt-2">Manage</a>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card text-bg-warning p-3">
            <h5>Lessons</h5>
            <h3>{{ $lessonsCount }}</h3>
            <a href="{{ route('lessons.index') }}" class="btn btn-light btn-sm mt-2">Manage</a>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card text-bg-danger p-3">
            <h5>Assignments</h5>
            <h3>{{ $assignmentsCount }}</h3>
            <a href="{{ route('assignments.index') }}" class="btn btn-light btn-sm mt-2">Manage</a>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card text-bg-info p-3">
            <h5>Grades</h5>
            <h3>{{ $gradesCount }}</h3>
            <a href="{{ route('grades.index') }}" class="btn btn-light btn-sm mt-2">Manage</a>
        </div>
    </div>
</div>
@endsection