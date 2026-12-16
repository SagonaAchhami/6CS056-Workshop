
@props(['course'])

<x-form-input
    name="name"
    label="Course Name"
    :value="$course->name"
/>

<x-form-textarea
    name="description"
    label="Description"
    :value="$course->description"
/>

<x-form-input
    name="duration"
    label="Duration (weeks)"
    type="number"
    :value="$course->duration"
/>

<x-form-input
    name="fee"
    label="Fee"
    type="number"
    :value="$course->fee"
/>

<div class="mb-4">

    <label for="difficulty" class="block text-[#66547C] font-medium mb-2">
        Difficulty
    </label>

    <select
        name="difficulty"
        id="difficulty"
        class="w-full px-4 py-2 border border-[#AA87AF] rounded-md bg-white text-[#66547C] focus:outline-none focus:ring-2 focus:ring-[#66547C]"
    >
        <option value="">Select Difficulty</option>

        <option value="Beginner" @selected(old('difficulty', $course->difficulty) == 'Beginner')>
            Beginner
        </option>

        <option value="Intermediate" @selected(old('difficulty', $course->difficulty) == 'Intermediate')>
            Intermediate
        </option>

        <option value="Advanced" @selected(old('difficulty', $course->difficulty) == 'Advanced')>
            Advanced
        </option>
    </select>

    @error('difficulty')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror

</div>

<div class="mb-4">

    <input type="hidden" name="is_active" value="0">

    <label class="flex items-center gap-2 text-[#66547C]">
        <input
            type="checkbox"
            name="is_active"
            value="1"
            class="accent-[#66547C]"
            @checked(old('is_active', $course->is_active))
        >

        Active Course
    </label>

    @error('is_active')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror

</div>
