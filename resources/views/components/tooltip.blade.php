<div
    class="relative z-60"
    x-data="{ open: false }"
    @mouseenter="open = true"
    @mouseleave="open = false"
>
    <button
        class="block"
        aria-haspopup="true"
        :aria-expanded="open"
        @focus="open = true"
        @focusout="open = false"
        @click.prevent
    >
        <i {{ $attributes->merge(['class' => 'fa-xl py-1 ' . $class]) }}></i>
    </button>
    <div class="z-10 absolute bottom-full -translate-x-full min-w-36">
        <div
            class="bg-white p-2 rounded overflow-hidden mb-2 border w-full"
            x-show="open"
            x-transition:enter="transition ease-out duration-200 transform"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-out duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            x-cloak
        >
            <div class="text-xs text-slate-800 tex-center">{{ $slot }}</div>
        </div>
    </div>
</div>
