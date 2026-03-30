@extends('admin.layout')

@section('title','Edit Assignment')

@section('content')
<h1>Edit Assignment</h1>
<form action="{{ route('assignments.update', $assignment->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" value="{{ $assignment->title }}" required>
    </div>
    <div class="mb-3">
        <label>Course</label>
        <select name="course_id" class="form-control">
            <option value="">-- Select Course --</option>
            @foreach($courses as $course)
                <option value="{{ $course->id }}" {{ $assignment->course_id == $course->id ? 'selected':'' }}>{{ $course->course_name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Instructions</label>
        <textarea name="instructions" class="form-control">{{ $assignment->instructions }}</textarea>
    </div>
    <div class="mb-3">
        <label>Deadline</label>
        <input type="datetime-local" name="deadline" class="form-control" value="{{ date('Y-m-d\TH:i', strtotime($assignment->deadline)) }}">
    </div>
    <button type="submit" class="btn btn-success">Update</button>
</form>
@endsection