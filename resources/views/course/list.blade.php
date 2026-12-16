
<x-layouts.app title="Courses">

    <h1 class="text-2xl font-bold text-[#66547C] mb-6">
        Courses
    </h1>

    <a href="{{ route('courses.create') }}"
       class="inline-block bg-[#66547C] text-white px-5 py-2 rounded-md hover:bg-[#92745B] mb-6">
        Create Course
    </a>

    {{-- Workshop 5: Search Courses --}}
    <div class="mb-6">

        <label for="course-search"
            class="block text-[#66547C] font-medium mb-2">
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="w-full px-4 py-2 border border-[#AA87AF] rounded-md bg-white text-[#66547C] focus:outline-none focus:ring-2 focus:ring-[#66547C]"
        >

    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow-sm border border-[#AA87AF]">

        <table class="w-full text-left border-collapse">

            <thead class="bg-[#66547C] text-white">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Duration</th>
                    <th class="px-4 py-3">Fee</th>
                    <th class="px-4 py-3">Difficulty</th>
                    <th class="px-4 py-3">Active</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>

            <tbody id="course-results">

                @forelse($courses as $course)

                    <tr class="border-b border-[#AA87AF] even:bg-[#FBEBDA] hover:bg-[#AA87AF]/20">

                        <td class="px-4 py-3 text-[#66547C]">{{ $course->id }}</td>
                        <td class="px-4 py-3 text-[#66547C]">{{ $course->name }}</td>
                        <td class="px-4 py-3 text-[#66547C]">{{ $course->duration }} weeks</td>
                        <td class="px-4 py-3 text-[#66547C]">{{ number_format($course->fee, 2) }}</td>
                        <td class="px-4 py-3 text-[#66547C]">{{ $course->difficulty }}</td>
                        <td class="px-4 py-3 text-[#66547C]">{{ $course->is_active ? 'Yes' : 'No' }}</td>

                        <td class="px-4 py-3">

                            <a href="{{ route('courses.show', $course) }}"
                               class="inline-block text-[#66547C] font-medium hover:underline mr-2">
                                View
                            </a>

                            <a href="{{ route('courses.edit', $course) }}"
                               class="inline-block text-[#92745B] font-medium hover:underline mr-2">
                                Edit
                            </a>

                            <x-delete-form :action="route('courses.destroy', $course)" />

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="px-4 py-4 text-center text-[#92745B]">
                            No courses found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let courseController = null;

        async function searchCourses(search) {

            // Cancel the previous request
            if (courseController) {
                courseController.abort();
            }

            // Create a new AbortController
            courseController = new AbortController();

            // Build the search URL
            const params = new URLSearchParams({
                search: search
            });

            const url = `{{ route('courses.search') }}?${params.toString()}`;

            try {
                // Send Fetch request
                const response = await fetch(url, {
                    signal: courseController.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                // Check response status
                if (!response.ok) {
                    throw new Error('Failed to search courses.');
                }

                // Convert response to JSON
                const courses = await response.json();

                // Clear existing rows
                courseResults.innerHTML = '';

                // Display message if no courses found
                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-4 py-4 text-center text-[#92745B]">
                                No courses found.
                            </td>
                        </tr>
                    `;
                    return;
                }

                // Display matching courses
                courses.forEach(course => {
                    courseResults.innerHTML += buildTableRow(course);
                });

            } catch (error) {

                // Ignore cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-4 text-center text-red-600">
                            Unable to load courses. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Build a table row
        function buildTableRow(course) {

            const escapeHTML = (value) => String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[char]);

            const id = Number(course.id);

            return `
                <tr class="border-b border-[#AA87AF] even:bg-[#FBEBDA] hover:bg-[#AA87AF]/20">

                    <td class="px-4 py-3 text-[#66547C]">${id}</td>
                    <td class="px-4 py-3 text-[#66547C]">${escapeHTML(course.name)}</td>
                    <td class="px-4 py-3 text-[#66547C]">${escapeHTML(course.duration)} weeks</td>
                    <td class="px-4 py-3 text-[#66547C]">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3 text-[#66547C]">${escapeHTML(course.difficulty)}</td>
                    <td class="px-4 py-3 text-[#66547C]">${course.is_active ? 'Yes' : 'No'}</td>

                    <td class="px-4 py-3">

                        <a href="/courses/${id}"
                           class="inline-block text-[#66547C] font-medium hover:underline mr-2">
                            View
                        </a>

                        <a href="/courses/${id}/edit"
                           class="inline-block text-[#92745B] font-medium hover:underline mr-2">
                            Edit
                        </a>

                        <form action="/courses/${id}"
                              method="POST"
                              class="inline-block"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">

                            <input type="hidden"
                                   name="_token"
                                   value="{{ csrf_token() }}">

                            <input type="hidden"
                                   name="_method"
                                   value="DELETE">

                            <button type="submit"
                                class="bg-[#AA87AF] text-white px-3 py-1 rounded-md hover:bg-[#66547C] cursor-pointer">
                                Delete
                            </button>

                        </form>

                    </td>
                </tr>
            `;
        }

        // Debouncing
        searchInput.addEventListener('input', function () {

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);

        });

    </script>

</x-layouts.app>
