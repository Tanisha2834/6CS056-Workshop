
<x-layouts.app title="Students">

    <h1>Students List</h1>

    <p>
        <a href="{{ route('students.create') }}" class="btn">
            Add New Student
        </a>
    </p>

    <!-- Student Search -->
    <input
        type="text"
        id="student-search"
        placeholder="Search students by name..."
    >

    <!-- Students Table -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            <!-- JavaScript will load students here -->
        </tbody>
    </table>

    <!-- Pagination -->
    <div>
        <button type="button" id="prev-page" disabled>
            Previous
        </button>

        <span id="page-info">Page 1 of 1</span>

        <button type="button" id="next-page" disabled>
            Next
        </button>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const searchInput = document.getElementById('student-search');
            const tableBody = document.getElementById('student-table-body');
            const prevButton = document.getElementById('prev-page');
            const nextButton = document.getElementById('next-page');
            const pageInfo = document.getElementById('page-info');

            let currentPage = 1;
            let lastPage = 1;
            let searchTimeout;
            let controller;

            function loadStudents(page = 1) {

                if (controller) {
                    controller.abort();
                }

                controller = new AbortController();

                tableBody.innerHTML = '<tr><td colspan="5">Loading...</td></tr>';

                const params = new URLSearchParams({
                    search: searchInput.value,
                    page: page
                });

                fetch(`{{ route('students.data') }}?${params}`, {
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: controller.signal
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Failed to load students');
                    }

                    return response.json();
                })
                .then(data => {

                    currentPage = data.current_page;
                    lastPage = data.last_page;

                    tableBody.innerHTML = '';

                    if (data.students.length === 0) {
                        tableBody.innerHTML =
                            '<tr><td colspan="5">No students found.</td></tr>';
                    }

                    data.students.forEach(student => {

                        const row = document.createElement('tr');

                        const idCell = document.createElement('td');
                        idCell.textContent = student.id;

                        const nameCell = document.createElement('td');
                        nameCell.textContent = student.name;

                        const emailCell = document.createElement('td');
                        emailCell.textContent = student.email;

                        const phoneCell = document.createElement('td');
                        phoneCell.textContent = student.phone;

                        const actionsCell = document.createElement('td');

                        const viewLink = document.createElement('a');
                        viewLink.href = `/students/${student.id}`;
                        viewLink.textContent = 'View';

                        const editLink = document.createElement('a');
                        editLink.href = `/students/${student.id}/edit`;
                        editLink.textContent = 'Edit';

                        const deleteForm = document.createElement('form');
                        deleteForm.action = `/students/${student.id}`;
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

                        actionsCell.appendChild(viewLink);
                        actionsCell.appendChild(document.createTextNode(' | '));
                        actionsCell.appendChild(editLink);
                        actionsCell.appendChild(document.createTextNode(' | '));
                        actionsCell.appendChild(deleteForm);

                        row.appendChild(idCell);
                        row.appendChild(nameCell);
                        row.appendChild(emailCell);
                        row.appendChild(phoneCell);
                        row.appendChild(actionsCell);

                        tableBody.appendChild(row);
                    });

                    pageInfo.textContent =
                        `Page ${currentPage} of ${lastPage}`;

                    prevButton.disabled = currentPage <= 1;
                    nextButton.disabled = currentPage >= lastPage;

                })
                .catch(error => {
                    if (error.name !== 'AbortError') {
                        tableBody.innerHTML =
                            '<tr><td colspan="5">Error loading students.</td></tr>';

                        console.error(error);
                    }
                });
            }

            // Initial load
            loadStudents();

            // Search with 500ms debounce
            searchInput.addEventListener('input', function () {
                clearTimeout(searchTimeout);

                searchTimeout = setTimeout(() => {
                    loadStudents(1);
                }, 500);
            });

            // Previous page
            prevButton.addEventListener('click', function () {
                if (currentPage > 1) {
                    loadStudents(currentPage - 1);
                }
            });

            // Next page
            nextButton.addEventListener('click', function () {
                if (currentPage < lastPage) {
                    loadStudents(currentPage + 1);
                }
            });

        });
    </script>

</x-layouts.app>
