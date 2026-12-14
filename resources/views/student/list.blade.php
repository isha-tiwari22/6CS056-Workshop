<x-layouts.app title="Students">

    <h1>Students</h1>

    <p>
        <a href="{{ route('students.create') }}" class="btn">
            Add New Student
        </a>
    </p>

    @if($students->isEmpty())
        <p>No students found.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($students as $student)
                    <tr>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->phone }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('students.show', $student) }}" class="btn">
                                    View
                                </a>

                                <a href="{{ route('students.edit', $student) }}" class="btn">
                                    Edit
                                </a>

                                <x-delete-form :action="route('students.destroy', $student)" />
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</x-layouts.app>
