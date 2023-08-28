@props([
    'align' => 'right'
])

<div class="relative inline-flex" x-data="{ open: false }">
    <button
        class="inline-flex justify-center items-center group"
        aria-haspopup="true"
        @click.prevent="open = !open"
        :aria-expanded="open"
    >
        <span class="flex items-center justify-center w-8 h-8 rounded-full dark:bg-gray-600 dark:border-gray-600 dark:text-gray-200 bg-gray-200 border-2 border-gray-600 text-md text-gray-700">
            {{ substr(auth()->user()->name, 0, 1) }}{{ substr(auth()->user()->surname, 0, 1) }}
        </span>
        {{-- <img class="w-8 h-8 rounded-full" src="{{ auth()->user()->profile_photo_url }}" width="32" height="32" alt="{{ auth()->user()->name }}" /> --}}
        {{-- <div class="flex items-center truncate">
            <span class="truncate ml-2 text-sm font-medium group-hover:text-slate-800">{{ auth()->user()->name }}</span>
            <svg class="w-3 h-3 shrink-0 ml-1 fill-current text-slate-400" viewBox="0 0 12 12">
                <path d="M5.9 11.4L.5 6l1.4-1.4 4 4 4-4L11.3 6z" />
            </svg>
        </div> --}}
    </button>
    <div
        class="origin-top-right z-10 absolute top-full min-w-44 bg-white border border-slate-200 py-1.5 rounded shadow-lg overflow-hidden mt-1 {{$align === 'right' ? 'right-0' : 'left-0'}}"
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
        <div class="pt-0.5 pb-2 px-3 mb-1 border-b border-slate-200">
            <div class="font-medium text-slate-800">{{ auth()->user()->name }}</div>
        </div>
        <ul class="w-full">
            <li class="flex flex-nowrap">
                <div class="flex items-center">
                    <span class="la la-key text-xl leading-none ml-1"></span>
                    <a class="font-medium text-sm text-indigo-500 hover:text-indigo-600 flex items-center py-1 px-1" href="{{ route('profile.show') }}"
                        @click="open = false"
                        @focus="open = true"
                        @focusout="open = false"
                        >
                            {{ __('generic.change_password') }}
                    </a>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <span class="la la-power-off text-xl leading-none ml-1"></span>
                    <form method="POST" action="{{ route('logout') }}" x-data>
                        @csrf

                        <a class="font-medium text-sm text-indigo-500 hover:text-indigo-600 flex items-center py-1 px-1"
                            href="{{ route('logout') }}"
                            @click.prevent="$root.submit();"
                            @focus="open = true"
                            @focusout="open = false"
                        >
                            {{ __('generic.logout') }}
                        </a>
                    </form>
                </div>
            </li>
        </ul>
    </div>
</div>
