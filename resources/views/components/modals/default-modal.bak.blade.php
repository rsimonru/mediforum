<div class="flex justify-center" {{ $attributes }} x-cloak>
    <!-- Modal -->
    <div x-show="open" x-on:keydown.escape.prevent.stop="open = false" role="dialog" aria-modal="true" x-id="['modal-title']" :aria-labelledby="$id('modal-title')"
        class="fixed inset-0 z-10 overflow-y-auto">
        <!-- Overlay -->
        {{-- <div x-show="open" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-50"></div> --}}


        <!-- Panel -->
        <div x-show="open" x-transition class="relative flex min-h-screen items-center justify-center p-4">
            <div x-trap.noscroll.inert="open" class="{{ $maxWidth }} relative overflow-y-auto rounded-xl bg-white p-0 shadow-lg">
                <!-- Title -->
                <div class="flex cursor-pointer items-center justify-between p-4 font-bold uppercase" :id="$id('modal-title')">
                    {{ $title ?? '' }}
                    <x-button @click="open=false" icon="cancel"></x-button>
                </div>

                <!-- Content -->
                <div class="mt-2 flex flex-col gap-3 px-6 text-sm text-gray-600">
                    {{ $content ?? '' }}
                </div>

                <!-- Buttons -->
                <div class="mt-8 flex justify-end space-x-2 p-2">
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
