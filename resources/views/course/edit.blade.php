
<x-layouts.app title="Edit Course">

    <h1>Edit Course</h1>
<x-course-form :course="$course" />
    <p>
        <a href="{{ route('courses.index') }}">Back to Courses List</a>
    </p>

</x-layouts.app>
