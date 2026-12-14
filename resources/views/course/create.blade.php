<x-layouts.app title="Add Course">

    <h1>Add New Course</h1>

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf

        @include('course._form', ['course' => new \App\Models\Course(['is_active' => true])])

        <button type="submit" class="btn">Save Course</button>

        <a href="{{ route('courses.index') }}" class="btn">
            Cancel
        </a>
    </form>

</x-layouts.app>
