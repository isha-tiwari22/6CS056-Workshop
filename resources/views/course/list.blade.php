<x-layouts.app title="Courses">

    <h1>Courses</h1>

    <p>
        <a href="{{ route('courses.create') }}" class="btn">
            Add New Course
        </a>
    </p>

    @if($courses->isEmpty())
        <p>No courses found.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Duration</th>
                    <th>Fee</th>
                    <th>Difficulty</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($courses as $course)
                    <tr>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->duration }} weeks</td>
                        <td>{{ $course->fee }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('courses.show', $course) }}" class="btn">
                                    View
                                </a>

                                <a href="{{ route('courses.edit', $course) }}" class="btn">
                                    Edit
                                </a>

                                <x-delete-form :action="route('courses.destroy', $course)" />
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</x-layouts.app>
