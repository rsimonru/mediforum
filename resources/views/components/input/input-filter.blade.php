<div>
    <div class="relative">
        {{-- <label class="dark:bg-gray-900 label absolute block bg-white top-0 ml-3 px-1 rounded font-heading text-gray-500 text-md uppercase" for="{{ $attributes->get('id') }}">{{ $label }}</label> --}}
        <input type="text" class="form-control mt-2 p-2 px-4 pt-4 uppercase" id="{{ $attributes->get('id') }}" {{ $attributes->whereStartsWith('wire:') }}>
        @error($attributes->get('id'))
            <div class="w-full text-right">
                <span class="text-xs text-red-500" role="alert">
                    {{ $message }}
                </span>
            </div>
        @enderror
    </div>
</div>
