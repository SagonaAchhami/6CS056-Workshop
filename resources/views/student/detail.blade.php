
<x-layouts.app title="Student Details">

    <div class="max-w-3xl mx-auto">

        <h1 class="text-2xl font-bold text-[#66547C] mb-6">
            Student Details
        </h1>

        <div class="bg-white rounded-lg shadow-sm border border-[#AA87AF] p-6 space-y-4">

            <p class="text-[#66547C]">
                <strong>ID:</strong>
                {{ $student->id }}
            </p>

            <p class="text-[#66547C]">
                <strong>Name:</strong>
                {{ $student->name }}
            </p>

            <p class="text-[#66547C]">
                <strong>Email:</strong>
                {{ $student->email }}
            </p>

            <p class="text-[#66547C]">
                <strong>Phone:</strong>
                {{ $student->phone }}
            </p>

            <p class="text-[#66547C]">
                <strong>Address:</strong>
                {{ $student->address }}
            </p>

            <p class="text-[#66547C]">
                <strong>Date of Birth:</strong>
                {{ $student->date_of_birth?->format('d M Y') }}
            </p>

            <p class="text-[#66547C]">
                <strong>Age:</strong>
                {{ $student->age ?? 'Not available' }}
            </p>

            <div class="flex flex-wrap gap-3 pt-4 border-t border-[#AA87AF]">

                <a href="{{ route('students.edit', $student) }}"
                    class="inline-block bg-[#66547C] text-white px-5 py-2 rounded-md hover:bg-[#92745B]">
                    Edit Student
                </a>

                <a href="{{ route('students.index') }}"
                    class="inline-block bg-[#AA87AF] text-white px-5 py-2 rounded-md hover:bg-[#92745B]">
                    Back to Students
                </a>

            </div>

        </div>

    </div>

</x-layouts.app>
