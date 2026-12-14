@extends('layouts.app')
@section('title', 'Add Course')
@section('content')
<div class="panel">
    <h2>Add Course</h2>
    <form method="POST" action="{{ route('courses.store') }}">
        @csrf
        <label>Name</label>
        <input name="name" value="{{ old('name') }}" required>
        <label>Description</label>
        <textarea name="description" required>{{ old('description') }}</textarea>
        <label>Duration (weeks)</label>
        <input type="number" name="duration" min="1" value="{{ old('duration') }}" required>
        <label>Fee</label>
        <input type="number" name="fee" min="0" step="0.01" value="{{ old('fee') }}" required>
        <label>Difficulty</label>
        <select name="difficulty" required>
            <option value="">Select difficulty</option>
            @foreach(['Easy', 'Medium', 'Hard'] as $level)
                <option value="{{ $level }}" @selected(old('difficulty') === $level)>{{ $level }}</option>
            @endforeach
        </select>
        <label>Active</label>
        <select name="is_active" required>
            <option value="1" @selected(old('is_active', '1') == '1')>Yes</option>
            <option value="0" @selected(old('is_active') === '0')>No</option>
        </select>
        <button type="submit">Save Course</button>
    </form>
    <a href="{{ route('courses.index') }}">Back to Courses</a>
</div>
@endsection
