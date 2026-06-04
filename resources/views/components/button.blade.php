@props(['icon'=>'', 'about'=>''])
@if (empty($about))
    <button {{ $attributes->merge(['type' => 'submit', 'class' => 'select-none inline-flex items-center px-4 py-2 bg-[#4272D8] disabled:bg-zinc-700 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#0F2167] disabled:opacity-50 transition ease-in-out duration-150']) }}>
@elseif($about === 'back')
    <button {{ $attributes->merge(['type' => 'submit', 'class' => 'select-none inline-flex items-center px-4 py-2 bg-[#e93966] hover:bg-[#b00] disabled:bg-zinc-700 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest disabled:opacity-50 transition ease-in-out duration-150']) }} onclick="history.back()">
@else
    <button {{ $attributes->merge(['type' => 'submit', 'class' => 'select-none inline-flex items-center px-4 py-2 bg-[#e93966] hover:bg-[#b00] disabled:bg-zinc-700 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest disabled:opacity-50 transition ease-in-out duration-150']) }}>
@endif
    @if($icon !== '')
        <i class="{{ $icon }}"></i>
    @endif
    {{ $slot }}
</button>
