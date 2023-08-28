@php
    $component_id = ($attributes->get('id')) ? $attributes->get('id'):$attributes->whereStartsWith('wire:model')->first();
    $height = ($attributes->get('data-height')) ? $attributes->get('data-height'):250;
    $class = "text-base text-primary-700 w-full";
    $divClass = "input-group";
    $labelClass= "label absolute block border rounded bg-gray-200 border-gray-300 text-gray-600 top-0 ml-4 px-2 font-heading z-10"
@endphp
<div class="relative flex flex-shrink flex-wrap text-sm mb-2 {{ $classElement }}">
    <div class="text-sm w-full">
        <label class="{{ $labelClass }}" for="{{ $attributes->get('id') }}">{{ $label }}</label>
        <div
        {{ $attributes->merge(['class' => $class . ' rounded text-base mt-3 pt-1 overflow-auto']) }}
            x-data="declareQuill()" wire:ignore x-ref="quill">
            <input  type="textarea" {{ $attributes->whereDoesntStartWith('wire:model') }}>
        </div>
    </div>
    @error($component_id)
        <div class="text-sm w-full">
            <div class="text-xs mt-1 text-rose-500">{{ $message }}</div>
        </div>
    @enderror
    <script>
        function declareQuill()
        {
            return {
                value: @entangle($attributes->wire('model')),
                editor: null,
                init() {
                    this.editor = new Quill(this.$refs.quill, {
                        theme: 'snow'
                    });
                    let delta = this.editor.clipboard.convert(this.value)
                    this.editor.setContents(delta, 'silent')
                    // this.editor.setText(this.value);
                    this.editor.on('text-change',function(delta, oldDelta, source) {
                        this.value = this.editor.getText();
                    });
                }
            }
        }
    </script>
</div>
