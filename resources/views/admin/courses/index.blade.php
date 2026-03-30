@extends('admin.layout')

@section('title','Courses')

@section('content')

<h1>Courses</h1>

<a href="{{ route('courses.create') }}" class="btn btn-primary mb-2">
Add Course
</a>

<table class="table table-bordered">

<thead>

<tr>
<th>ID</th>
<th>Name</th>
<th>Action</th>
</tr>

</thead>

<tbody>

@foreach($courses as $course)

<tr>

<td>{{ $course->id }}</td>

<td>{{ $course->course_name }}</td>

<td>

<a href="{{ route('courses.edit',$course->id) }}" class="btn btn-warning btn-sm">
Edit
</a>

<form action="{{ route('courses.destroy',$course->id) }}" method="POST" style="display:inline-block">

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