@php
    $component_id = ($attributes->get('id')) ? $attributes->get('id'):$attributes->whereStartsWith('wire:model')->first();
    $height = ($attributes->get('data-height')) ? $attributes->get('data-height'):250;
    $class = "text-base text-primary-700 w-full";
    $divClass = "input-group";
    $labelClass= "label absolute block border rounded bg-gray-200 border-gray-300 text-gray-600 top-0 ml-4 px-2 font-heading z-10";
    $errors_name = $attributes->whereStartsWith('wire:model')->first();
@endphp
<div class="relative flex flex-shrink flex-wrap text-sm mb-2 {{ $classElement }}">
    <div class="text-sm w-full">
        <label class="{{ $labelClass }}" for="{{ $attributes->get('id') }}">{{ $label }}</label>
        <div
        {{ $attributes->merge(['class' => $class . ' rounded text-base mt-3 pt-1 overflow-auto']) }}
            x-data="{ value: @entangle($attributes->wire('model')) }"
            x-init="
                tinymce.init({
                    target: $refs.tinymce,
                    themes: 'modern',
                    height: {{ $height }},
                    menubar: false,
                    branding: false,
                    plugins: ['lists','code'],
                    toolbar: 'undo redo | formatselect | ' +
                        'bold italic backcolor | alignleft aligncenter ' +
                        'alignright alignjustify | bullist numlist outdent indent | ' +
                        'removeformat | code help',
                    setup: function(editor) {
                        editor.on('init', function (e) {
                            if (value != null) {
                                editor.setContent(value)
                            }
                        })
                        editor.on('blur', function(e) {
                            value = editor.getContent()
                        })
                    }
                })
            "
            wire:ignore
        >
            <input x-ref="tinymce" type="textarea" {{ $attributes->whereDoesntStartWith('wire:model') }}>
        </div>
    </div>
    @error($errors_name)
        <div class="text-sm w-full">
            <div class="text-xs mt-1 text-rose-500">{{ $message }}</div>
        </div>
    @enderror
</div>
