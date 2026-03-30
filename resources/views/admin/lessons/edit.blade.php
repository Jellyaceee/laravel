@extends('admin.layout')

@section('title','Add Lesson')

@section('content')
<h1>Add Lesson</h1>
<form action="{{ route('lessons.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Lesson Name</label>
        <input type="text" name="lesson_name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Teacher</label>
        <select name="teacher_id" class="form-control">
            <option value="">-- Select Teacher --</option>
            @foreach($teachers as $teacher)
                <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control"></textarea>
    </div>
    <button type="submit" class="btn btn-success">Save</button>
</form>
@endsection