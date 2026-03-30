@extends('admin.layout')

@section('title','Lessons')

@section('content')

<h1>Lessons</h1>

<a href="{{ route('lessons.create') }}" class="btn btn-primary mb-2">
Add Lesson
</a>

<table class="table table-bordered">

<thead>

<tr>

<th>ID</th>
<th>Title</th>
<th>Course</th>
<th>Action</th>

</tr>

</thead>

<tbody>

@foreach($lessons as $lesson)

<tr>

<td>{{ $lesson->id }}</td>

<td>{{ $lesson->title }}</td>

<td>{{ $lesson->course?->course_name }}</td>

<td>

<a href="{{ route('lessons.edit',$lesson->id) }}" class="btn btn-warning btn-sm">
Edit
</a>

<form action="{{ route('lessons.destroy',$lesson->id) }}" method="POST" style="display:inline-block">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">

Delete

</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

@endsection