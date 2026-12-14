@extends('layouts.app')
@section('title', 'Edit Student')
@section('content')
<div class="panel">
    <h2>Edit Student</h2>
    <form method="POST" action="{{ route('students.update', $student) }}">
        @csrf
        @method('PUT')
        <label>Name</label>
        <input name="name" value="{{ old('name', $student->name) }}" required>
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $student->email) }}" required>
        <label>Phone</label>
        <input name="phone" value="{{ old('phone', $student->phone) }}" required>
        <label>Address</label>
        <textarea name="address">{{ old('address', $student->address) }}</textarea>
        <label>Date of Birth</label>
        <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth) }}">
        <button type="submit">Update Student</button>
    </form>
    <a href="{{ route('students.index') }}">Back to Students</a>
</div>
@endsection
