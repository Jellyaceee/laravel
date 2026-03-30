@extends('admin.layout')

@section('title','Grades')

@section('content')
<h1>Grades</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<a href="{{ route('grades.create') }}" class="btn btn-primary mb-3">Add Grade</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Student</th>
            <th>Assignment</th>
            <th>Score</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($grades as $grade)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $grade->student->name }}</td>
            <td>{{ $grade->assignment->title }}</td>
            <td>{{ $grade->score }}</td>
            <td>
                <a href="{{ route('grades.edit', $grade->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('grades.destroy', $grade->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this grade?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">No grades found.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection