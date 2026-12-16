
@props([
    'name',
    'label',
    'value' => ''
])

<div class="mb-4">

    <label for="{{ $name }}"
        class="block text-[#66547C] font-medium mb-2">
        {{ $label }}
    </label>

    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes->merge([
            'class' => 'w-full px-4 py-2 border border-[#AA87AF] rounded-md bg-white text-[#66547C] focus:outline-none focus:ring-2 focus:ring-[#66547C] focus:border-[#66547C] min-h-24'
        ]) }}
    >{{ old($name, $value) }}</textarea>

    @error($name)
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror

</div>
