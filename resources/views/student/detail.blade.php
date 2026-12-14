@extends('layouts.app')
@section('title', 'Student Details')
@section('content')
<div class="panel">
    <h2>Student Details</h2>
    <p><strong>Name:</strong> {{ $student->name }}</p>
    <p><strong>Email:</strong> {{ $student->email }}</p>
    <p><strong>Phone:</strong> {{ $student->phone }}</p>
    <p><strong>Address:</strong> {{ $student->address ?? 'Not provided' }}</p>
    <p><strong>Date of Birth:</strong> {{ $student->date_of_birth ?? 'Not provided' }}</p>
    <a href="{{ route('students.edit', $student) }}">Edit Student</a>
    <a href="{{ route('students.index') }}">Back to Students</a>
</div>
@endsection
