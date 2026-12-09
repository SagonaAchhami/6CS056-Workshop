
<x-layouts.app title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    {{-- Workshop 5: Student Search --}}
    <div class="form-group">
        <label for="student-search">Search Students</label>

        <input
            type="search"
            id="student-search"
            placeholder="Search by student name..."
        >
    </div>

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

        {{-- Student data will be loaded using Fetch API --}}
        <tbody id="student-results">
        </tbody>

    </table>

    {{-- Pagination buttons --}}
    <div class="pagination">

        <button type="button" id="previous-page" disabled>
            Previous
        </button>

        <span id="page-info">Page 1 of 1</span>

        <button type="button" id="next-page" disabled>
            Next
        </button>

    </div>

    <script>

        const searchInput = document.querySelector('#student-search');
        const studentResults = document.querySelector('#student-results');

        const previousButton = document.querySelector('#previous-page');
        const nextButton = document.querySelector('#next-page');
        const pageInfo = document.querySelector('#page-info');

        let currentPage = 1;
        let lastPage = 1;

        let searchTimeout;
        let studentController = null;

        // Load students from the server
        async function loadStudents(page = 1) {

            // Cancel previous request
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            const params = new URLSearchParams({
                page: page,
                search: searchInput.value
            });

            const url = `{{ route('students.data') }}?${params.toString()}`;

            try {

                const response = await fetch(url, {
                    signal: studentController.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Failed to load students.');
                }

                const data = await response.json();

                currentPage = data.current_page;
                lastPage = data.last_page;

                renderStudents(data.students);
                updateStudentPagination();

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);

                studentResults.innerHTML = `
                    <tr>
                        <td colspan="5">
                            Unable to load students. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Display students in the table
        function renderStudents(students) {

            studentResults.innerHTML = '';

            if (students.length === 0) {

                studentResults.innerHTML = `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;

                return;
            }

            students.forEach(student => {

                studentResults.innerHTML += buildTableRow(student);

            });
        }

        // Create a table row for each student
        function buildTableRow(student) {

            const escapeHTML = (value) => String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[char]);

            const id = Number(student.id);

            return `
                <tr>
                    <td>${id}</td>
                    <td>${escapeHTML(student.name)}</td>
                    <td>${escapeHTML(student.email)}</td>
                    <td>${escapeHTML(student.phone)}</td>

                    <td>
                        <a href="/students/${id}">View</a>

                        <a href="/students/${id}/edit">Edit</a>

                        <form action="/students/${id}"
                              method="POST"
                              class="inline-form"
                              onsubmit="return confirm('Are you sure you want to delete this student?')">

                            <input type="hidden"
                                   name="_token"
                                   value="{{ csrf_token() }}">

                            <input type="hidden"
                                   name="_method"
                                   value="DELETE">

                            <button type="submit" class="btn">
                                Delete
                            </button>

                        </form>
                    </td>
                </tr>
            `;
        }

        // Update pagination buttons
        function updateStudentPagination() {

            pageInfo.textContent = `Page ${currentPage} of ${lastPage}`;

            previousButton.disabled = currentPage <= 1;

            nextButton.disabled = currentPage >= lastPage;
        }

        // Search students with debounce
        searchInput.addEventListener('input', function () {

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {

                loadStudents(1);

            }, 300);

        });

        // Previous page
        previousButton.addEventListener('click', function () {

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

        // Load students when the page opens
        document.addEventListener('DOMContentLoaded', function () {

            loadStudents(1);

        });

    </script>

</x-layouts.app>
