@extends('layouts.app')
@section('title', 'Add Student')
@section('content')
<div class="panel">
    <h2>Add Student</h2>
    <form method="POST" action="{{ route('students.store') }}">
        @csrf
        <label>Name</label>
        <input name="name" value="{{ old('name') }}" required>
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        <label>Phone</label>
        <input name="phone" value="{{ old('phone') }}" required>
        <label>Address</label>
        <textarea name="address">{{ old('address') }}</textarea>
        <label>Date of Birth</label>
        <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}">
        <button type="submit">Save Student</button>
    </form>
    <a href="{{ route('students.index') }}">Back to Students</a>
</div>
@endsection
