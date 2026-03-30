@extends('admin.layout')

@section('title','Edit User')

@section('content')

<h1>Edit User</h1>

<a href="{{ route('users.index') }}" class="btn btn-secondary mb-3">
Back
</a>

<div class="card">

<div class="card-body">

<form action="{{ route('users.update',$user->id) }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">

<label class="form-label">Name</label>

<input 
type="text" 
name="name" 
value="{{ $user->name }}" 
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">Email</label>

<input 
type="email" 
name="email" 
value="{{ $user->email }}" 
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">Role</label>

<select name="role" class="form-control">

<option value="admin" {{ $user->role=='admin'?'selected':'' }}>
Admin
</option>

<option value="teacher" {{ $user->role=='teacher'?'selected':'' }}>
Teacher
</option>

<option value="student" {{ $user->role=='student'?'selected':'' }}>
Student
</option>

</select>

</div>

<button type="submit" class="btn btn-success">

Update User

</button>

</form>

</div>

</div>

@endsection