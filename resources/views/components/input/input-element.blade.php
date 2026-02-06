@props([
    'fontClass' => 'text-base',
])
@php
    $component_id = ($attributes->get('id')) ? $attributes->get('id'):$attributes->whereStartsWith('wire:model')->first();
    $clean_component_id = str_replace('.', '_', $component_id);
    $class = $fontClass." text-primary-700 bg-gray-100 border border-gray-300 w-full h-10 px-3";
    $divClass = "input-group";
    $labelClass= "label absolute block border rounded bg-gray-200 border-gray-300 text-gray-600 top-0 ml-4 px-2 font-heading"
@endphp
@if ($edit == true)
    @if ($attributes->get('type')=="password")
        <div class="relative flex flex-shrink flex-wrap text-sm mb-2 {{ $classElement }}">
            <div class="text-sm w-full">
                @if(!empty($label))
                    <label class="{{ $labelClass }}" for="{{ $attributes->get('id') }}">{{ $label }}</label>
                @endif
                <div>
                    <input type="password" {{ $attributes->merge(['class' => ' form-input w-full pr-8 pl-3 mt-3 pt-3 '. $class]) }}>
                    <div class="absolute inset-0 left-auto flex items-center">
                        <a class="inline-flex items-center justify-center leading-5 text-slate-400 bg-gray-100 font-medium px-3 mt-3 pt-1 mr-0.5 cursor-pointer"
                            onclick="togglePassword('{{$component_id}}')"><i class="fa fa-lg fa-eye"></i></a>
                    </div>
                </div>
            </div>
            @error($component_id)
                <div class="text-sm w-full">
                    <div class="text-xs mt-1 text-rose-500">{{ $message }}</div>
                </div>
            @enderror
        </div>
    @elseif ($attributes->get('type')=="file")
        <div class="relative flex flex-shrink flex-wrap text-sm mb-2 {{ $classElement }}">
            <div class="text-sm w-full" x-data="{}">
                @if(!empty($label))
                    <label class="{{ $labelClass }}" for="{{ $attributes->get('id') }}">{{ $label }}</label>
                @endif
                <div  x-on:click="$refs.{{ $clean_component_id }}.click()">
                    <div {{ $attributes->merge(['class' => $class . ' rounded text-base border mt-3 pt-3 overflow-auto']) }} wire:ignore>
                        &nbsp;

                        <input type="file" id="{{ $component_id }}" x-ref="{{ $clean_component_id }}" class="hidden" {{ $attributes->whereStartsWith('wire:model') }} {{ $attributes->whereStartsWith('accept') }}>
                    </div>
                    @if(empty($addOn))
                        <div class="absolute inset-0 left-auto flex items-center pointer-events-none h-10 px-0 mt-2 pt-2 ">
                            <span class="btn btn_primary text-slate-400 bg-gray-200 font-medium mr-0.5 border border-gray-300">{{ __('generic.choose_file') }}</span>
                        </div>
                    @else
                        <div class="absolute inset-0 left-auto flex items-center pointer-events-none">
                            <span class="btn btn_primary text-slate-400 bg-gray-200 font-medium h-10 px-1 mt-1 pt-1 mr-0.5 border border-gray-300"><i class="{{ $addOn }}"></i></span>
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
    @else
        <div class="relative flex flex-shrink flex-wrap text-sm mb-2 {{ $classElement }}">
            <div class="text-sm w-full">
                @if(!empty($label))
                <label class="{{ $labelClass }}" for="{{ $attributes->get('id') }}">{{ $label }}</label>
                @endif
                <div class="">
                    <input type="{{ $attributes->get('type') ?? 'text' }}"  value="{{ $value }}" {{ $attributes->merge(['class' => ' w-full pr-8 pl-3 mt-3 pt-3 '. $class]) }}>
                    @if(!empty($addOn))
                        <div class="absolute inset-0 left-auto flex items-center pointer-events-none">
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
    @endif
@else
    <div class="relative flex flex-shrink text-sm mb-2 {{ $classElement }}">
        <div class="text-sm w-full">
            <label class="{{ $labelClass }}" for="{{ $attributes->get('id') }}">{{ $label }}</label>
            <div class="{{ $divClass }}">
                <div {{ $attributes->merge(['class' => $class . ' rounded text-base border mt-3 pt-3 overflow-auto']) }}>
                    {{ $value }}
                </div>
                @if(!empty($addOn))
                    <div class="btn btn_primary uppercase input-group-item mt-3 pt-3"><i class="{{ $addOn }}"></i></div>
                @endif
            </div>
        </div>
    </div>
@endif
