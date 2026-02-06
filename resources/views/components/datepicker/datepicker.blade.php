@php
    $component_id = ($attributes->get('id')) ? $attributes->get('id'):$attributes->whereStartsWith('wire:model')->first();
    $clean_component_id = str_replace('.', '_', $component_id);
    $class = "text-base text-primary-700 bg-gray-100 border border-gray-300 w-full h-10 px-3";
    $labelClass= "label absolute block border rounded bg-gray-200 border-gray-300 text-gray-600 top-0 ml-4 px-2 font-heading z-10";
    $errors_name = $attributes->whereStartsWith('wire:model')->first();
@endphp
<div class="relative flex flex-shrink flex-wrap text-sm mb-2 {{ $classElement }}"
    wire:ignore
    {{-- wire:key="{{ ($attributes->get('wire:key')) ? $attributes->get('wire:key').now() : $clean_component_id.now() }}" --}}
    wire:key="{{ ($attributes->get('wire:key')) ? $attributes->get('wire:key') : $clean_component_id }}"
    >
    <div class="text-sm w-full">
        @if(!empty($label))
            <label class="{{ $labelClass }}" for="{{ $attributes->get('id') }}">{{ $label }}</label>
        @endif
        <div class="text-sm w-full">
            <div x-data="{
                    value: @entangle($attributes->wire('model')),
                    instance: null,
                    init() {
                        if(this.instance){
                            this.instance.destroy();
                        }
                        let fixed_date = (this.value) ? moment(this.value).add({{now()->getTimezone()->getOffset(now())/3600}}, 'hours').format('YYYY-MM-DD') : null;
                        let options = {
                            static: true,
                            disableMobile: true,
                            wrap: true,
                            locale: '{{ app()->getLocale() }}',
                            altInput: true,
                            altFormat: '{{ config('locale.languages.'.app()->getLocale().'.5') }}'
                        };
                        this.instance = flatpickr(this.$refs.{{ $clean_component_id }}, options);
                        $watch('value', value => ((this.instance) ? this.instance.setDate(value, false) : null));
                        this.value = fixed_date;


                    },
                    clearDate() {
                        this.instance.clear();
                        this.value = null;
                    }
                }"
                x-ref="{{ $clean_component_id }}"
                x-bind:value="value"
                {{ $attributes->merge(['class' => 'flex absolute w-full pr-8 pl-3 mt-3 pt-3 '. $class]) }}>

                <input type="text" {{ $attributes->whereDoesntStartWith('wire:model')->merge(['class' => $class . ' text-center flex relative w-full pr-9 pl-3 mt-3 pt-3 ']) }} data-input >
                @if($allowClear)
                    <span @click.stop="clearDate()" class="flex relative font-medium px-1 mt-1 pt-0 ml-auto z-10 w-4 cursor-pointer">
                        <i class="las la-times ml-2"></i>
                    </span>
                @endif
                {{-- @if(!empty($addOn))
                    <div class="absolute inset-0 left-auto flex items-center pointer-events-none pt-0 h-10 z-10">
                        <span class="btn btn_primary text-slate-400 bg-gray-200 font-medium px-1 mt-3 h-10 pt-0 mr-0.5 border border-gray-300"><i class="{{ $addOn }}"></i></span>
                    </div>
                @endif --}}
            </div>
        </div>
    </div>
    @error($errors_name)
        <div class="text-sm w-full">
            <div class="text-xs mt-1 text-rose-500">{{ $message }}</div>
        </div>
    @enderror
</div>
