<div class="relative inline-flex" x-data="{ open: false }">
    @php
        $session_company = session('company');
        $companies = App\Models\Company::emtGet(0, -1, ['name' => 'asc'], ['active' => 1]);
    @endphp
        <button
            class="inline-flex justify-center items-center group"
            aria-haspopup="true"
            @click.prevent="open = !open"
            :aria-expanded="open"
        >
            <span class="flex items-center justify-center w-8 h-8 rounded-full dark:bg-gray-600 dark:border-gray-600 dark:text-gray-200 bg-gray-200 border-2 border-gray-600 text-md text-gray-700">
                {{ $session_company->code }}
            </span>

        </button>
        <div
            class="origin-top-right z-10 absolute top-full min-w-36 bg-white border border-slate-200 py-1.5 rounded shadow-lg overflow-hidden mt-1 {{$align === 'right' ? 'right-0' : 'left-0'}}"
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
            <ul class="w-full">
                @foreach($companies as $company)
                <li class="flex flex-nowrap">
                    <div class="flex items-center">
                        <a class="font-medium text-sm text-indigo-500 hover:text-indigo-600 flex items-center py-1 px-1" href="{{ emt_signedRoute('user-company', ['company_id' => $company->id]) }}"
                            @click="open = false"
                            @focus="open = true"
                            @focusout="open = false"
                            >
                                {{ $company->name }}
                        </a>
                    </div>
                </li>
                @endforeach
            </ul>
        </div>
</div>
