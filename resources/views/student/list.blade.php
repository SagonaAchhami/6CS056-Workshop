
<x-layouts.app title="Students">

    <h1 class="text-2xl font-bold text-[#66547C] mb-6">
        Students
    </h1>

    <a href="{{ route('students.create') }}"
       class="inline-block bg-[#66547C] text-[#FBEBDA] px-5 py-2 rounded-md hover:bg-[#92745B] mb-6">
        Create Student
    </a>

    {{-- Workshop 5: Student Search --}}
    <div class="mb-6">
        <label for="student-search"
            class="block text-[#66547C] font-medium mb-2">
            Search Students
        </label>

        <input
            type="search"
            id="student-search"
            placeholder="Search by student name..."
            class="w-full px-4 py-2 border border-[#AA87AF] rounded-md bg-white text-[#66547C] focus:outline-none focus:ring-2 focus:ring-[#66547C]"
        >
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow-sm border border-[#AA87AF]">

        <table class="w-full text-left border-collapse">

            <thead class="bg-[#66547C] text-[#FBEBDA]">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Phone</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>

            {{-- Student data will be loaded using Fetch API --}}
            <tbody id="student-results">
            </tbody>

        </table>

    </div>

    {{-- Pagination buttons --}}
    <div class="flex items-center justify-center gap-4 mt-6">

        <button type="button" id="previous-page" disabled
            class="bg-[#AA87AF] text-[#FBEBDA] px-4 py-2 rounded-md hover:bg-[#66547C] disabled:opacity-50 cursor-pointer">
            Previous
        </button>

        <span id="page-info" class="text-[#66547C] font-medium">
            Page 1 of 1
        </span>

        <button type="button" id="next-page" disabled
            class="bg-[#AA87AF] text-[#FBEBDA] px-4 py-2 rounded-md hover:bg-[#66547C] disabled:opacity-50 cursor-pointer">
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
                        <td colspan="5" class="px-4 py-4 text-center text-red-600">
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
                        <td colspan="5" class="px-4 py-4 text-center text-[#66547C]">
                            No students found.
                        </td>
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
                <tr class="border-b border-[#AA87AF] even:bg-[#FBEBDA] hover:bg-[#AA87AF]/30">

                    <td class="px-4 py-3 text-[#66547C]">${id}</td>
                    <td class="px-4 py-3 text-[#66547C]">${escapeHTML(student.name)}</td>
                    <td class="px-4 py-3 text-[#66547C]">${escapeHTML(student.email)}</td>
                    <td class="px-4 py-3 text-[#66547C]">${escapeHTML(student.phone)}</td>

                    <td class="px-4 py-3">
                        <a href="/students/${id}"
                           class="inline-block text-[#66547C] font-medium hover:underline mr-2">
                            View
                        </a>

                        <a href="/students/${id}/edit"
                           class="inline-block text-[#92745B] font-medium hover:underline mr-2">
                            Edit
                        </a>

                        <form action="/students/${id}"
                              method="POST"
                              class="inline-block"
                              onsubmit="return confirm('Are you sure you want to delete this student?')">

                            <input type="hidden"
                                   name="_token"
                                   value="{{ csrf_token() }}">

                            <input type="hidden"
                                   name="_method"
                                   value="DELETE">

                            <button type="submit"
                                class="bg-[#AA87AF] text-[#FBEBDA] px-3 py-1 rounded-md hover:bg-[#66547C] cursor-pointer">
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
