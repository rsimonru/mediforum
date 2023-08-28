@switch($iSkin)
    @case(1)
        @php
            $vcClass = 'bg-primary-200 text-primary-700 px-3 py-1 h-11';
        @endphp
    @break
    @case(2)
        @php
            $vcClass = 'bg-primary-500 text-white px-3 py-1';
        @endphp
    @break
    @case(3)
        @php
            $vcClass = 'bg-red-100 text-primary-700 px-3 py-1 h-11';
        @endphp
    @break
    @default
        @php
            $vcClass = 'bg-primary-200 text-primary-700 px-3 py-1 h-11';
        @endphp
    @break
@endswitch
@php
    $vcComponent_id = ($attributes->get('id')) ? $attributes->get('id'):$attributes->whereStartsWith('wire:model')->first();
@endphp
<div
    x-data="input_mask('{{ $vcType }}')"
    x-init="initMask('{{ $vcComponent_id }}')"
    class="relative flex flex-shrink flex-wrap text-sm mb-2 {{ $classElement }}"
>
    <div class="text-sm w-full">
        @if(!empty($vcLabel))
        <label class="label absolute block bg-gray-200 border rounded border-gray-300 text-gray-600 top-0 ml-4 px-2 font-heading " for="{{ $vcComponent_id }}">{{ $vcLabel }}</label>
        @endif
        <div class="input-group input-addon input-addon-prepend input-group-item">
            <input
                id="{{ $vcComponent_id }}"
                x-ref="{{ $vcComponent_id }}"
                type="{{ $attributes->get('type') ?? 'text' }}" {{ $attributes->merge(['class' => $vcClass . ' form-control mt-3 pt-3 text-base']) }}
                >
            @if(!empty($vcAddOn))
                <div class="btn btn_primary uppercase input-group-item mt-3 pt-2"><i class="{{ $vcAddOn }}"></i></div>
            @endif
        </div>
    </div>

    @error($vcComponent_id)
        <div class="text-sm w-full">
            <small class="block mt-2 invalid-feedback">{{ $message }}</small>
        </div>
    @enderror
</div>
