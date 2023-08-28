<div {{ $attributes }} >
    <!-- Modal backdrop -->
    <div
        class="fixed inset-0 bg-slate-900 bg-opacity-30 z-50 transition-opacity"
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-out duration-100"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        aria-hidden="true"
        x-cloak
    ></div>
    <!-- Modal dialog -->
    <div
        {{-- id="scrollbar-modal" --}}
        class="fixed inset-0 z-50 flex items-center my-4 justify-center px-4 sm:px-6"
        role="dialog"
        aria-modal="true"
        x-show="open"
        x-transition:enter="transition ease-in-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in-out duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-4"
        x-cloak
    >
        @if($diposable)
        <div class="bg-white rounded shadow-lg w-full {{ $maxWidth }}" @click.outside="open = false" @keydown.escape.window="open = false">
        @else
        <div class="bg-white rounded shadow-lg w-full {{ $maxWidth }}">
        @endif
            <!-- Modal header -->
            <div class="sticky top-0 px-5 py-3 bg-white border-b border-slate-200">
                <div class="flex justify-between items-center">
                    <div class="font-semibold text-slate-800">{{ $title ?? '' }}</div>
                    @if($diposable)
                        <button class="text-slate-400 hover:text-slate-500" @click="open = false">
                            <div class="sr-only">Close</div>
                            <svg class="w-4 h-4 fill-current">
                                <path d="M7.95 6.536l4.242-4.243a1 1 0 111.415 1.414L9.364 7.95l4.243 4.242a1 1 0 11-1.415 1.415L7.95 9.364l-4.243 4.243a1 1 0 01-1.414-1.415L6.536 7.95 2.293 3.707a1 1 0 011.414-1.414L7.95 6.536z" />
                            </svg>
                        </button>
                    @endif
                </div>
            </div>
            <!-- Modal content -->
            <div class="px-5 py-4">
                <div class="text-sm">
                    {{ $content ?? '' }}
                </div>
            </div>
            <!-- Modal footer -->
            <div class="sticky bottom-0 px-5 py-4 bg-white border-t border-slate-200">
                <div class="flex flex-wrap justify-end space-x-2">
                    @if ($btnCancel)
                        <x-button @click="open=false" icon="cancel">
                            <span class="hidden lg:block">{{ __('generic.button_cancel') }}</span>
                        </x-button>
                    @endif
                    {{ $buttons ?? '' }}
                </div>
            </div>
        </div>
    </div>
</div>
