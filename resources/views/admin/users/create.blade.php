@extends('admin.layout')

@section('title','Create User')

@section('content')

<h1>Create User</h1>

<a href="{{ route('users.index') }}" class="btn btn-secondary mb-3">
Back
</a>

<div class="card">

<div class="card-body">

<form action="{{ route('users.store') }}" method="POST">

@csrf

<div class="mb-3">

<label class="form-label">Name</label>

<input type="text" name="name" class="form-control" required>

</div>

<div class="mb-3">

<label class="form-label">Email</label>

<input type="email" name="email" class="form-control" required>

</div>

<div class="mb-3">

<label class="form-label">Password</label>

<input type="password" name="password" class="form-control" required>

</div>

<div class="mb-3">

<label class="form-label">Role</label>

<select name="role" class="form-control">

<option value="admin">Admin</option>
<option value="teacher">Teacher</option>
<option value="student">Student</option>

</select>

</div>

<button type="submit" class="btn btn-success">

Save User

</button>

</form>

</div>

</div>

@endsection