@extends('admin.layout')

@section('title','Users')

@section('content')

<h1>Users</h1>

<a href="{{ route('users.create') }}" class="btn btn-primary mb-2">
Add User
</a>

<table class="table table-bordered">

<thead>

<tr>

<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Action</th>

</tr>

</thead>

<tbody>

@foreach($users as $user)

<tr>

<td>{{ $user->id }}</td>

<td>{{ $user->name }}</td>

<td>{{ $user->email }}</td>

<td>{{ $user->role }}</td>

<td>

<a href="{{ route('users.edit',$user->id) }}" class="btn btn-warning btn-sm">
Edit
</a>

<form action="{{ route('users.destroy',$user->id) }}" method="POST" style="display:inline-block">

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