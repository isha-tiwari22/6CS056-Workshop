<x-layouts.app title="Course Details">

    <h1>Course Details</h1>

    <table>
        <tr>
            <th>Name</th>
            <td>{{ $course->name }}</td>
        </tr>

        <tr>
            <th>Description</th>
            <td>{{ $course->description ?? 'Not available' }}</td>
        </tr>

        <tr>
            <th>Duration</th>
            <td>{{ $course->duration }} weeks</td>
        </tr>

        <tr>
            <th>Fee</th>
            <td>{{ number_format((float) $course->fee, 2) }}</td>
        </tr>

        <tr>
            <th>Difficulty</th>
            <td>{{ $course->difficulty }}</td>
        </tr>

        <tr>
            <th>Status</th>
            <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
        </tr>
    </table>

    <p>
        <a href="{{ route('courses.edit', $course) }}" class="btn">
            Edit Course
        </a>

        <a href="{{ route('courses.index') }}" class="btn">
            Back to Courses
        </a>
    </p>

</x-layouts.app>
