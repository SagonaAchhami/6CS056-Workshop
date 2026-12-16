
<x-layouts.app title="Course Details">

    <div class="max-w-3xl mx-auto">

        <h1 class="text-2xl font-bold text-[#66547C] mb-6">
            Course Details
        </h1>

        <div class="bg-white rounded-lg shadow-sm border border-[#AA87AF] p-6 space-y-4">

            <p class="text-[#66547C]">
                <strong>ID:</strong>
                {{ $course->id }}
            </p>

            <p class="text-[#66547C]">
                <strong>Name:</strong>
                {{ $course->name }}
            </p>

            <p class="text-[#66547C]">
                <strong>Description:</strong>
                {{ $course->description }}
            </p>

            <p class="text-[#66547C]">
                <strong>Duration:</strong>
                {{ $course->duration }} weeks
            </p>

            <p class="text-[#66547C]">
                <strong>Fee:</strong>
                {{ number_format($course->fee, 2) }}
            </p>

            <p class="text-[#66547C]">
                <strong>Difficulty:</strong>
                {{ $course->difficulty }}
            </p>

            <p class="text-[#66547C]">
                <strong>Active:</strong>
                {{ $course->is_active ? 'Yes' : 'No' }}
            </p>

            <div class="flex flex-wrap gap-3 pt-4 border-t border-[#AA87AF]">

                <a href="{{ route('courses.edit', $course) }}"
                    class="inline-block bg-[#66547C] text-white px-5 py-2 rounded-md hover:bg-[#92745B]">
                    Edit Course
                </a>

                <a href="{{ route('courses.index') }}"
                    class="inline-block bg-[#AA87AF] text-white px-5 py-2 rounded-md hover:bg-[#92745B]">
                    Back to Courses
                </a>

            </div>

        </div>

    </div>

</x-layouts.app>
