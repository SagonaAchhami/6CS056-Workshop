
@props(['type' => 'success'])

@if(session($type))
    <div class="bg-[#FBEBDA] text-[#66547C] border border-[#AA87AF] px-4 py-3 rounded-lg mb-4">
        {{ session($type) }}
    </div>
@endif
