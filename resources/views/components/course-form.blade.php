
@props(['course' => null])

<form
    action="{{ $course ? route('courses.update', $course) : route('courses.store') }}"
    method="POST"
>
    @csrf

    @if ($course)
        @method('PUT')
    @endif

    <x-form-input
        name="name"
        label="Course Name"
        :value="$course?->name"
    />

    <x-form-input
        name="code"
        label="Course Code"
        :value="$course?->code"
    />

    <x-form-textarea
        name="description"
        label="Description"
        :value="$course?->description"
    />

    <x-form-input
        name="fee"
        label="Course Fee"
        type="number"
        :value="$course?->fee"
        step="0.01"
        min="0"
    />

    <x-form-input
        name="duration"
        label="Duration (Months)"
        type="number"
        :value="$course?->duration"
        min="1"
    />

    <button type="submit" class="btn">
        {{ $course ? 'Update Course' : 'Save Course' }}
    </button>
</form>
