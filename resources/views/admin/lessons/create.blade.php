@extends('admin.layout')

@section('title','Create Lesson')

@section('content')

<h1>Create Lesson</h1>

<a href="{{ route('lessons.index') }}" class="btn btn-secondary mb-3">
Back
</a>

<div class="card">

<div class="card-body">

<form action="{{ route('lessons.store') }}" method="POST">

@csrf

<div class="mb-3">

<label class="form-label">Course</label>

<select name="course_id" class="form-control" required>

@foreach($courses as $course)

<option value="{{ $course->id }}">
{{ $course->course_name }}
</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label class="form-label">Lesson Title</label>

<input 
type="text" 
name="title" 
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">Content</label>

<textarea 
name="content"
class="form-control"
rows="5"></textarea>

</div>

<button type="submit" class="btn btn-success">

Save Lesson

</button>

</form>

</div>

</div>

@endsection