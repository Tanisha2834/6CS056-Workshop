
<x-layouts.app title="Course Details">

    <h1>Course Details</h1>

    <p><strong>ID:</strong> {{ $course->id }}</p>
    <p><strong>Course Name:</strong> {{ $course->name }}</p>
    <p><strong>Course Code:</strong> {{ $course->code }}</p>
    <p><strong>Description:</strong> {{ $course->description }}</p>
    <p><strong>Fee:</strong> {{ $course->fee }}</p>
    <p><strong>Duration:</strong> {{ $course->duration }} Months</p>

    <p>
        <a href="{{ route('courses.index') }}">Back to Courses List</a>
        |
        <a href="{{ route('courses.edit', $course) }}">Edit Course</a>
    </p>

</x-layouts.app>
