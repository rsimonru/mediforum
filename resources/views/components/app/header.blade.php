<header class="sticky top-0 bg-white border-b border-slate-200 z-30">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-12 -mb-px">

            <!-- Header: Left side -->
            <div class="flex">

                <!-- Hamburger button -->
                <button
                    class="text-slate-500 hover:text-slate-600 lg:hidden"
                    @click.stop="sidebarOpen = !sidebarOpen"
                    aria-controls="sidebar"
                    :aria-expanded="sidebarOpen"
                >
                    <span class="sr-only">Open sidebar</span>
                    <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <rect x="4" y="5" width="16" height="2" />
                        <rect x="4" y="11" width="16" height="2" />
                        <rect x="4" y="17" width="16" height="2" />
                    </svg>
                </button>

            </div>

            <!-- Header: Right side -->
            <div class="w-full flex items-center space-x-3">
                <div class="flex w-full">
                    <a class="flex items-center space-x-3" href="/">
                        <img src="/storage/companies/{{ session('company')->id }}/logo_peq.png" class="h-8 mr-2">
                        {{-- <img src="/img/logo.png" class="h-8 mr-2"> --}}
                        {{-- {{ session('company')->name }} --}}
                    </a>
                </div>
                <!-- Search Button with Modal -->

                <!-- Notifications button -->
                {{-- <x-dropdown-notifications align="right" /> --}}

                <!-- Info button -->
                {{-- <x-dropdown-help align="right" /> --}}

                <!-- Divider -->
                <hr class="w-px h-6 bg-slate-200" />

                <!-- User button -->
                <x-app.dropdown-companies align="right" />
                <x-app.dropdown-profile align="right" />

            </div>

        </div>
    </div>
</header>
