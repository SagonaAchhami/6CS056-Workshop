
<x-layouts.app title="Edit Student">

    <div class="max-w-3xl mx-auto">

        <h1 class="text-2xl font-bold text-[#66547C] mb-6">
            Edit Student
        </h1>

        <div class="bg-white border border-[#AA87AF] rounded-lg shadow-sm p-6">

            <form action="{{ route('students.update', $student) }}" method="POST">
                @csrf
                @method('PUT')

                @include('students.form', ['student' => $student])

                <div class="flex flex-wrap gap-3 mt-6">

                    <button type="submit"
                        class="bg-[#66547C] text-white px-5 py-2 rounded-md hover:bg-[#92745B] cursor-pointer">
                        Update Student
                    </button>

                    <a href="{{ route('students.index') }}"
                        class="bg-[#AA87AF] text-white px-5 py-2 rounded-md hover:bg-[#92745B]">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-layouts.app>
