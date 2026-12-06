
<x-layouts.app title="Courses">

    <h1>Courses List</h1>

    <p>
        <a href="{{ route('courses.create') }}" class="btn">
            Add New Course
        </a>
    </p>

    @if ($courses->isEmpty())
        <p>No courses found.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Code</th>
                    <th>Fee</th>
                    <th>Duration</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->code }}</td>
                        <td>{{ $course->fee }}</td>
                        <td>{{ $course->duration }}</td>
                        <td>
                            <a href="{{ route('courses.show', $course) }}">View</a> |
                            <a href="{{ route('courses.edit', $course) }}">Edit</a> |
                            <x-delete-form :action="route('courses.destroy', $course)" />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</x-layouts.app>
