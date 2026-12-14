<x-layouts.app title="Add Student">

    <h1>Add New Student</h1>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <x-students.form :student="new \App\Models\Student()" />

        <button type="submit" class="btn">Save Student</button>

        <a href="{{ route('students.index') }}" class="btn">
            Cancel
        </a>
    </form>

</x-layouts.app>
