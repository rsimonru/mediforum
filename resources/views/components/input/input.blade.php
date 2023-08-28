@php
$vcComponent_id_ori = ($attributes->get('id')) ? $attributes->get('id'):$attributes->whereStartsWith('wire:model')->first();
$vcComponent_id = str_replace('.','_',$vcComponent_id_ori);
@endphp
<div>
    <div class="input-group mb-2 form-control-addon-within">
        @if($vcLabel)
        <div class="input-addon input-addon-prepend input-group-item w-60 min-w-min ">{{ $vcLabel }}</div>
        @endif
        <input
            {{ $attributes->whereStartsWith('wire:model') }}
            type="{{ $attributes->get('type') ?? 'text' }}"
            {{ $attributes->merge(['class' => 'form-control input-group-item']) }}>
        @if ($attributes->get('type')=="password")
            <button type="button"
                    class="btn btn-link text-gray-600 dark:text-gray-600 la la-eye text-xl leading-none"
                    data-toggle="password-visibility">
            </button>
        @endif
        @if(!empty($vcAddOn))
            <div class="input-addon input-addon-append input-group-item"><i class="{{ $vcAddOn }}"></i></div>
        @endif
    </div>
    @error($vcComponent_id_ori)
        <div class="text-sm w-full">
            <small class="block mt-2 invalid-feedback">{{ $message }}</small>
        </div>
    @enderror
</div>
