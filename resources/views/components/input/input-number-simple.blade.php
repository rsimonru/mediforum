@php
    $vcComponent_id_ori = ($attributes->get('id')) ? $attributes->get('id'):$attributes->whereStartsWith('wire:model')->first();
    $vcComponent_id = str_replace('.','_',$vcComponent_id_ori);
@endphp

<div class="w-full"
    x-data="inputNumeric()"
    x-init="loadOptions('{{ $vcComponent_id }}')"
    >

    <div class="input-group input-addon input-addon-prepend input-group-item mb-2">
        <input type="text" {{ $attributes->whereDoesntStartWith('wire:model')->merge(['class' => 'form-control input-group-item']) }}
            {{ ($attributes->get('id')) ? '':'id='.$vcComponent_id }} x-on:change="update()">
        <input type="hidden" {{ $attributes->whereStartsWith('wire:model') }} id="numeric_{{ $vcComponent_id }}">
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

