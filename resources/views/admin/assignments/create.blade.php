@extends('admin.layout')

@section('title','Create Assignment')

@section('content')

<h1>Create Assignment</h1>

<a href="{{ route('assignments.index') }}" class="btn btn-secondary mb-3">Back</a>

<div class="card">
    <div class="card-body">

        {{-- Display Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Display Custom Error from Try-Catch --}}
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('assignments.store') }}" method="POST">
            @csrf

            {{-- Lesson Dropdown --}}
            <div class="mb-3">
                <label class="form-label">Lesson</label>
                <select name="lesson_id" class="form-control" required>
                    <option value="">-- Select Lesson --</option>
                    @foreach($lessons as $lesson)
                        <option value="{{ $lesson->id }}" 
                            {{ old('lesson_id') == $lesson->id ? 'selected' : '' }}>
                            {{ $lesson->title }}
                            @if($lesson->course)
                                (Course: {{ $lesson->course->course_name }})
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Assignment Title --}}
            <div class="mb-3">
                <label class="form-label">Assignment Title</label>
                <input 
                    type="text" 
                    name="title" 
                    class="form-control"
                    value="{{ old('title') }}"
                    required>
            </div>

            {{-- Instructions --}}
            <div class="mb-3">
                <label class="form-label">Instructions</label>
                <textarea 
                    name="instructions"
                    class="form-control"
                    rows="5"
                    required>{{ old('instructions') }}</textarea>
            </div>

            {{-- Deadline --}}
            <div class="mb-3">
                <label class="form-label">Deadline</label>
                <input 
                    type="date" 
                    name="deadline"
                    class="form-control"
                    value="{{ old('deadline') }}"
                    required>
            </div>

            <button type="submit" class="btn btn-success">Save Assignment</button>
        </form>

    </div>
</div>

@endsection