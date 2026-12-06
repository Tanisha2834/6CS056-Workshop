<x-layouts.app title="Edit Student">

    <h1>Edit Student</h1>

    <x-students.form :student="$student" />

    <p>
        <a href="{{ route('students.index') }}">Back to Students List</a>
    </p>

</x-layouts.app>
