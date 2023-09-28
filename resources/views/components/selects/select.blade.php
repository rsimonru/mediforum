@php
    $component_id_ori = ($attributes->get('id')) ? $attributes->get('id'):$attributes->whereStartsWith('wire:model')->first();
    $component_id = str_replace('.','_',$component_id_ori);
    $errors_name = $attributes->whereStartsWith('wire:model')->first();
@endphp
<div x-data="dropdown_select('single')"
    x-init="loadOptions('{{ $component_id }}')"
    class="{{ $attributes->merge(['class' => 'flex flex-col mb-2'])->get('class') }} "
    wire:key="{{ ($attributes->get('wire:key')) ? $attributes->get('wire:key').now() : $component_id.now() }}">
    <style>
        [x-cloak] {
            display: none;
        }
    </style>
    <div class="relative text-sm w-full" wire:ignore>
        @if(!empty($label))
        <label class="label absolute block bg-gray-200 border rounded border-gray-300 text-gray-600 ml-4 px-2" for="{{ $component_id }}" style="z-index:1">{{ $label }}</label>
        @endif
        <select class="hidden" {{ $attributes }} autocomplete="off">
            <option value="">Sin valor</option>
            {{ $slot }}
            @if ($options)
                @foreach ($options as $option)
                    <option value="{{ $option['value'] }}">
                        {{ $option['option'] }}
                    </option>
                @endforeach
            @endif
        </select>
        <div class="flex flex-wrap w-full border-0">
            <div class="inline-block relative w-full">
                <div class="flex flex-col items-center w-full">
                    <div @click="open" class="w-full flex flex-nowrap">
                        <div class="flex rounded mt-3 pt-3 pb-1 px-3 border border-gray-300 bg-gray-100 w-full h-10">
                            <div class="flex w-auto truncate">
                                <div class="flex flex-wrap w-full">
                                    <template x-for="(option,index) in selected" :key="option.value">
                                        <div class="flex justify-center items-center mx-1 font-medium px-2 bg-none w-full">
                                            <div class="flex w-full flex-initial text-base truncate" x-html="option.text"></div>
                                            @if($allowClear)
                                                <div class="flex flex-row-reverse cursor-pointer">
                                                    <div @click.stop="remove(option)">
                                                        <i class="las la-times ml-2"></i>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </template>
                                    <div x-show="selected.length==0" class="flex border-0">
                                        <span class="px-3 text-base w-full text-gray-400 bg-gray-100 border-0">{{ $attributes->get('placeholder') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex ml-auto">
                                <button type="button" class="cursor-pointer w-6">
                                    <i :class="isOpen() ? 'las la-angle-up' : 'las la-angle-down'"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="w-full" x-cloak>
                        <div x-show.transition.origin.top="isOpen()" class="absolute shadow top-100 bg-white min-w-min left-0 rounded w-full z-60 border" @click.away="close">
                            <div class="flex flex-col p-2 w-full" x-show="optionsLength > 10">
                                <input class="w-full h-full p-2 rounded border border-grey-200" id="search_{{ $component_id }}" x-model="search" x-ref="searchInput">
                            </div>
                            <div class="flex flex-col w-full max-h-60 overflow-y-auto">
                                <template x-for="(option,index) in options" :key="index">
                                    <div>
                                        <template x-if="option.value!=''">
                                            <div class="cursor-pointer w-full border-gray-100 rounded-t border-b hover:bg-blue-200" @click="select(index)">
                                                <div x-bind:class="option.selected ? 'border-blue-600 bg-blue-100' : ''" class="flex w-full items-center py-1 px-2 pl-2 border-transparent border-l-2 relative">
                                                    <div class="w-full items-center flex">
                                                        <div class="mx-2 leading-6" x-model="option" x-html="option.text"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @error($errors_name)
        <div class="text-sm w-full">
            <div class="text-xs mt-1 text-rose-500">{{ $message }}</div>
        </div>
    @enderror
</div>
