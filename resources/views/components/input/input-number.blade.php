@php
    $component_id = ($attributes->get('id')) ? $attributes->get('id'):$attributes->whereStartsWith('wire:model')->first();
    $clean_component_id = str_replace('.', '_', $component_id);
    $class = "text-base text-primary-700 bg-gray-100 border border-gray-300 w-full h-10 px-3";
    $divClass = "input-group";
    $labelClass= "label absolute block border rounded bg-gray-200 border-gray-300 text-gray-600 top-0 ml-4 px-2 font-heading"
@endphp

<div class="relative flex flex-shrink flex-wrap text-sm mb-2 {{ $classElement }}"
    x-data="inputNumeric()"
    x-init="loadOptions('{{ $clean_component_id }}')"
    @updatenumericvalue.window="updateValue()"
>
    <div class="text-sm w-full">
        @if(!empty($label))
            <label class="{{ $labelClass }}" for="{{ $attributes->get('id') }}">{{ $label }}</label>
        @endif
        <div class="">
            <input type="{{ $attributes->get('type') ?? 'text' }}"
            {{ $attributes->whereDoesntStartWith('wire:model')->merge(['class' => $class . ' w-full pr-9 pl-3 mt-3 pt-3 ']) }}
            {{ ($attributes->get('id')) ? '':'id='.$clean_component_id }} x-on:change="update()"
            >
            <input type="hidden" {{ $attributes->whereStartsWith('wire:model') }} id="numeric_{{ $clean_component_id }}">
            @if(!empty($addOn))
                <div class="absolute inset-0 left-auto flex items-center pointer-events-none pt-3 h-10">
                    <span class="btn btn_primary text-slate-400 bg-gray-200 font-medium px-1 mt-3 pt-3 mr-0.5 border border-gray-300"><i class="{{ $addOn }}"></i></span>
                </div>
            @endif
        </div>
    </div>

    @error($component_id)
        <div class="text-sm w-full">
            <div class="text-xs mt-1 text-rose-500">{{ $message }}</div>
        </div>
    @enderror
</div>

