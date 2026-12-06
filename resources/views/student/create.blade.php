<x-layouts.app title="Add Student">

    <h1>Add New Student</h1>

    <x-students.form />

    <p>
        <a href="{{ route('students.index') }}">Back to Students List</a>
    </p>

</x-layouts.app>
