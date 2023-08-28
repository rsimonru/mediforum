@props(['icon' => 'plus'])
<div class="relative inline-flex" x-data="{ open: false }">
    <x-button icon="{{ $icon }}" @click.prevent="open = !open" :hideText="true"></x-button>
    <div
        class="origin-top-right z-10 absolute top-full left-0 min-w-36 bg-white border border-slate-200 py-1.5 rounded shadow-lg overflow-hidden mt-1"
        @click.outside="open = false"
        @keydown.escape.window="open = false"
        x-show="open"
        x-transition:enter="transition ease-out duration-200 transform"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-out duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        x-cloak
    >
        <ul>
            {{ $slot }}
        </ul>
    </div>
</div>
