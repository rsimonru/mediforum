 <div class="flex flex-shrink input-group text-sm items-center mb-2">
     <div class="input-addon input-addon-prepend input-group-item w-40 h-20 min-w-min">{{ $label }}</div>
     <textarea class="form-control input-group-item h-20 rounded-r w-full resize-none" {{ $attributes->whereStartsWith('wire:model') }}>{{ $value }}</textarea>
     {{-- <div class="bg-primary-200 text-primary-700 px-3 py-1 rounded-r">
     </div> --}}
 </div>
