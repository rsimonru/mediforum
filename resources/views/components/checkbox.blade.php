{{-- <input type="checkbox" {!! $attributes->merge(['class' => 'rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500']) !!}> --}}
@props([
    'edit', 'type', 'icon',
])
@php
    $component_id = ($attributes->get('id')) ? $attributes->get('id'):$attributes->whereStartsWith('wire:model')->first();
    $classElement = $attributes->get('classElement');
    $label = $attributes->get('label');
    $type = isset($type) ? $type : 'checkbox';
    $edit = isset($edit) ? $edit : true;
    $icon = isset($icon) ? $icon : '';
    $labelClass= "label absolute block border rounded bg-gray-200 border-gray-300 text-gray-600 top-0 ml-4 px-2 font-heading";
@endphp
<div class="{{ $classElement }}">
    @if ($type == 'switch')
        <div class="relative flex flex-shrink flex-wrap text-sm w-full mb-2">
            <div class="flex-grow text-sm w-full">
                <label class="{{ $labelClass }}" for="{{ $attributes->get('id') }}">{{ $label }}</label>
                <div class="{{ $attributes->merge(['class' => 'px-3 h-10 mt-3 pt-3 text-base text-primary-700 bg-gray-100 border border-gray-300'])->get('class') }}">
                    <label class="switch h-6" aria-expanded="false">
                        <input type="checkbox" autocomplete="off" {{ $attributes }}>
                        <span class="ml-2"></span>
                    </label>
                </div>
            </div>
            @error($component_id)
                <div class="text-sm w-full">
                    <div class="text-xs mt-1 text-rose-500">{{ $message }}</div>
                </div>
            @enderror
        </div>
    @else
        @if($edit == true)
            <label class="custom-checkbox mt-2">
                <input type="checkbox" {!! $attributes->merge(['class' => 'border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500']) !!}>
                {{-- <input type="checkbox" autocomplete="off" {{ $attributes }}> --}}
                <span></span>
                {{ $slot }}
                <span>
                    @if (!empty($icon))
                        <x-icons :icon="$icon"></x-icons>
                    @endif
                    @if (!empty($label))
                    {!! $label !!}
                    @endif
                </span>
            </label>
        @else
            <label class="" {{ $attributes->merge(['class' => 'custom-checkbox mt-2'])}}>
                {{-- <label>&nbsp;X&nbsp;</label> --}}
                <label><i class="la la-lg la-chess-board my-2 mr-1"></i></label>
                <span></span>
                {{ $slot }}
                <span>
                    @if (!empty($icon))
                        <x-icons :icon="$icon"></x-icons>
                    @endif
                    @if (!empty($label))
                    {!! $label !!}
                    @endif
                </span>
            </label>
        @endif
    @endif
</div>
