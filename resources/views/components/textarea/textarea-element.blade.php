@php
    $component_id = ($attributes->get('id')) ? $attributes->get('id'):$attributes->whereStartsWith('wire:model')->first();
    $clean_component_id = str_replace('.', '_', $component_id);
    $class = "text-base text-primary-700 bg-gray-100 border border-gray-300 w-full px-3";
    $divClass = "input-group";
    $labelClass= "label absolute block border rounded bg-gray-200 border-gray-300 text-gray-600 top-0 ml-4 px-2 font-heading"
@endphp
<div class="relative flex flex-shrink flex-wrap text-sm mb-2 {{ $classElement }}">
    <div class="text-sm w-full">
        @if(!empty($label))
            <label class="{{ $labelClass }}" for="{{ $attributes->get('id') }}">{{ $label }}</label>
        @endif
        <textarea rows="{{ $attributes->get('rows') ?? 2 }}"
        {{ $attributes->merge(['class' => ' w-full pr-8 pl-3 mt-3 pt-3 '. $class]) }}
        {{ $attributes->whereStartsWith('wire:model') }}>{{ $value }}</textarea>
    </div>
    @error($component_id)
        <div class="text-sm w-full">
            <div class="text-xs mt-1 text-rose-500">{{ $message }}</div>
        </div>
    @enderror
</div>
