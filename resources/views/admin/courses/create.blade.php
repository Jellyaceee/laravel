@extends('admin.layout')

@section('title','Create Course')

@section('content')

<h1>Create Course</h1>

<a href="{{ route('courses.index') }}" class="btn btn-secondary mb-3">
Back
</a>

<div class="card">

<div class="card-body">

<form action="{{ route('courses.store') }}" method="POST">

@csrf

<div class="mb-3">

<label class="form-label">Course Name</label>

<input 
type="text" 
name="course_name" 
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">Description</label>

<textarea 
name="description" 
class="form-control"
rows="4"></textarea>

</div>

<button type="submit" class="btn btn-success">

Save Course

</button>

</form>

</div>

</div>

@endsection