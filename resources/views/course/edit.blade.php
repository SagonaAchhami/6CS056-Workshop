
<x-layouts.app title="Edit Course">

    <div class="max-w-3xl mx-auto">

        <h1 class="text-2xl font-bold text-[#66547C] mb-6">
            Edit Course
        </h1>

        <div class="bg-white border border-[#AA87AF] rounded-lg shadow-sm p-6">

            <form action="{{ route('courses.update', $course) }}" method="POST">
                @csrf
                @method('PUT')

                @include('course._form', ['course' => $course])

                <div class="flex gap-3 mt-6">
                    <button type="submit"
                        class="bg-[#66547C] text-white px-5 py-2 rounded-md hover:bg-[#92745B] cursor-pointer">
                        Update Course
                    </button>

                    <a href="{{ route('courses.index') }}"
                        class="bg-[#AA87AF] text-white px-5 py-2 rounded-md hover:bg-[#92745B]">
                        Cancel
                    </a>
                </div>

            </form>

        </div>

    </div>

</x-layouts.app>
