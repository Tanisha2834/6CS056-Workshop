
<x-layouts.app title="Courses">

    <h1>Courses List</h1>

    <p>
        <a href="{{ route('courses.create') }}" class="btn">
            Add New Course
        </a>
    </p>

    <!-- Course Search -->
    <input
        type="text"
        id="course-search"
        placeholder="Search courses by name..."
    >

    <!-- Courses Table -->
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

        <tbody id="course-results">
            <!-- JavaScript loads courses here -->
        </tbody>
    </table>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const searchInput = document.getElementById('course-search');
            const results = document.getElementById('course-results');

            let searchTimeout;
            let controller;

            function loadCourses() {

                if (controller) {
                    controller.abort();
                }

                controller = new AbortController();

                results.innerHTML =
                    '<tr><td colspan="6">Loading...</td></tr>';

                const params = new URLSearchParams({
                    search: searchInput.value
                });

                fetch(`{{ route('courses.search') }}?${params}`, {
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: controller.signal
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Failed to load courses');
                    }

                    return response.json();
                })
                .then(courses => {

                    results.innerHTML = '';

                    if (courses.length === 0) {
                        results.innerHTML =
                            '<tr><td colspan="6">No courses found.</td></tr>';
                        return;
                    }

                    courses.forEach(course => {

                        const row = document.createElement('tr');

                        const id = document.createElement('td');
                        id.textContent = course.id;

                        const name = document.createElement('td');
                        name.textContent = course.name;

                        const code = document.createElement('td');
                        code.textContent = course.code;

                        const fee = document.createElement('td');
                        fee.textContent = course.fee;

                        const duration = document.createElement('td');
                        duration.textContent = course.duration;

                        const actions = document.createElement('td');

                        const viewLink = document.createElement('a');
                        viewLink.href = `/courses/${course.id}`;
                        viewLink.textContent = 'View';

                        const editLink = document.createElement('a');
                        editLink.href = `/courses/${course.id}/edit`;
                        editLink.textContent = 'Edit';

                        const deleteForm = document.createElement('form');
                        deleteForm.action = `/courses/${course.id}`;
                        deleteForm.method = 'POST';
                        deleteForm.style.display = 'inline';

                        const csrf = document.createElement('input');
                        csrf.type = 'hidden';
                        csrf.name = '_token';
                        csrf.value = '{{ csrf_token() }}';

                        const method = document.createElement('input');
                        method.type = 'hidden';
                        method.name = '_method';
                        method.value = 'DELETE';

                        const deleteButton = document.createElement('button');
                        deleteButton.type = 'submit';
                        deleteButton.textContent = 'Delete';

                        deleteForm.appendChild(csrf);
                        deleteForm.appendChild(method);
                        deleteForm.appendChild(deleteButton);

                        actions.appendChild(viewLink);
                        actions.appendChild(document.createTextNode(' | '));
                        actions.appendChild(editLink);
                        actions.appendChild(document.createTextNode(' | '));
                        actions.appendChild(deleteForm);

                        row.appendChild(id);
                        row.appendChild(name);
                        row.appendChild(code);
                        row.appendChild(fee);
                        row.appendChild(duration);
                        row.appendChild(actions);

                        results.appendChild(row);
                    });

                })
                .catch(error => {
                    if (error.name !== 'AbortError') {
                        results.innerHTML =
                            '<tr><td colspan="6">Error loading courses.</td></tr>';

                        console.error(error);
                    }
                });
            }

            // Load courses initially
            loadCourses();

            // Search with 500ms debounce
            searchInput.addEventListener('input', function () {
                clearTimeout(searchTimeout);

                searchTimeout = setTimeout(function () {
                    loadCourses();
                }, 500);
            });

        });
    </script>

</x-layouts.app>
