@php
$component_id = ($attributes->get('id')) ? $attributes->get('id'):$attributes->whereStartsWith('wire:model')->first();
$clean_component_id = str_replace('.', '_', $component_id);
$class = "text-sm text-primary-700 bg-gray-100 border border-gray-300 w-full h-10 px-3";
@endphp
<div>
    <div class="input-group mb-2 form-control-addon-within">
        @if($label)
        <div class="input-addon input-addon-prepend input-group-item w-60 min-w-min ">{{ $label }}</div>
        @endif
        <input type="{{ $attributes->get('type') ?? 'text' }}" value="{{ $value }}" {{ $attributes->merge(['class' => ' w-full pl-3 pt-3 '. $class]) }}>
        @if ($attributes->get('type')=="password")
            <button type="button"
                    class="btn btn-link text-gray-600 dark:text-gray-600 la la-eye text-xl leading-none"
                    data-toggle="password-visibility">
            </button>
        @endif
        @if(!empty($addOn))
            <div class="input-addon input-addon-append input-group-item"><i class="{{ $addOn }}"></i></div>
        @endif
    </div>
    @error($component_id)
        <div class="text-sm w-full">
            <small class="block mt-2 invalid-feedback">{{ $message }}</small>
        </div>
    @enderror
</div>
