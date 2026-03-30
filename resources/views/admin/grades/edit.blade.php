@extends('admin.layout')

@section('title','Edit Grade')

@section('content')
<h1>Edit Grade</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('grades.update', $grade->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Student</label>
        <select name="student_id" class="form-control" required>
            <option value="">-- Select Student --</option>
            @foreach($students as $student)
                <option value="{{ $student->id }}" {{ $grade->student_id == $student->id ? 'selected' : '' }}>
                    {{ $student->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Assignment</label>
        <select name="assignment_id" class="form-control" required>
            <option value="">-- Select Assignment --</option>
            @foreach($assignments as $assignment)
                <option value="{{ $assignment->id }}" {{ $grade->assignment_id == $assignment->id ? 'selected' : '' }}>
                    {{ $assignment->title }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Score</label>
        <input type="number" name="score" class="form-control" value="{{ $grade->score }}" required>
    </div>

    <button type="submit" class="btn btn-success">Update</button>
</form>
@endsection