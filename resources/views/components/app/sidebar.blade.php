<div>
    @php
        $menus = session('menus');
        // dd($menus);
    @endphp
    <!-- Sidebar backdrop (mobile only) -->
    <div
        class="fixed inset-0 bg-slate-900 bg-opacity-30 z-40 lg:hidden lg:z-auto transition-opacity duration-200"
        :class="sidebarOpen ? 'opacity-100' : 'opacity-0 pointer-events-none'"
        aria-hidden="true"
        x-cloak
    ></div>

    <!-- Sidebar -->
    <div
        id="sidebar"
        class="flex flex-col absolute z-40 left-0 top-0 lg:static lg:left-auto lg:top-auto lg:translate-x-0 h-screen overflow-y-scroll lg:overflow-y-auto no-scrollbar w-64 lg:w-20 lg:sidebar-expanded:!w-64 2xl:!w-64 shrink-0 bg-slate-800 p-4 transition-all duration-200 ease-in-out"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-64'"
        @click.outside="sidebarOpen = false"
        @keydown.escape.window="sidebarOpen = false"
        x-cloak="lg"
    >
        <!-- Links -->
        <div class="space-y-8">
            <!-- Pages group -->
            <div>
                Grupo Mediforum
                <ul class="mt-3">
                    @foreach ($menus as $menu)
                        @php
                            $submenu = $menu['submenu']->first();
                            $segments = url_segments(emt_signedURL($submenu['route']));
                        @endphp
                        <li class="px-3 py-2 rounded-sm mb-0.5 last:mb-0 @if(in_array(Request::segment(1), [$segments[0]])){{ 'bg-slate-900' }}@endif" x-data="{ open: {{ in_array(Request::segment(1), [$segments[0]]) ? 1 : 0 }} }">
                            <a class="block text-slate-200 hover:text-white truncate transition duration-200 @if(in_array(Request::segment(1), [$segments[0]])){{ 'hover:text-slate-200' }}@endif" href="#0" @click.prevent="sidebarExpanded ? open = !open : sidebarExpanded = true">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <span class="text-lg {{ $menu['icon'] }}"></span>
                                        @php
                                            $menu_name = json_decode($menu['description'],true);
                                            $menu_name = $menu_name[app()->getLocale()] ?? $menu_name[config('app.fallback_locale')];
                                        @endphp
                                        <span class="text-sm font-medium ml-3 lg:opacity-0 lg:sidebar-expanded:opacity-100 2xl:opacity-100 duration-200">{{ $menu_name }}</span>
                                    </div>
                                    <!-- Icon -->
                                    <div class="flex shrink-0 ml-2 lg:opacity-0 lg:sidebar-expanded:opacity-100 2xl:opacity-100 duration-200">
                                        <svg class="w-3 h-3 shrink-0 ml-1 fill-current text-slate-400 @if(in_array(Request::segment(1), [$segments[0]])){{ 'rotate-180' }}@endif" :class="open ? 'rotate-180' : 'rotate-0'" viewBox="0 0 12 12">
                                            <path d="M5.9 11.4L.5 6l1.4-1.4 4 4 4-4L11.3 6z" />
                                        </svg>
                                    </div>
                                </div>
                            </a>

                            @php
                                $group = '*.*';
                            @endphp
                            <div class="lg:hidden lg:sidebar-expanded:block 2xl:block">
                                <ul class="pl-5 mt-1 @if(!in_array(Request::segment(1), [$segments[0]])){{ 'hidden' }}@endif" :class="open ? '!block' : 'hidden'">
                                    @foreach ($menu['submenu'] as $submenu)
                                        @php
                                            $segments = url_segments(emt_signedURL($submenu['route']));
                                            $submenu_name = json_decode($submenu['description'], true);
                                            $submenu_name = $submenu_name[app()->getLocale()] ?? $submenu_name[config('app.fallback_locale')];
                                            if ($submenu['group_description']) {
                                                $submenu_group = json_decode($submenu['group_description'], true);
                                                $submenu_group = $submenu_group[app()->getLocale()] ?? $submenu_group[config('app.fallback_locale')];
                                            }
                                        @endphp
                                        @if ($group != $submenu['group'] && !empty($submenu['group']))
                                            @php
                                                $group = $submenu['group'];
                                            @endphp
                                            <li class="mb-1">
                                                <span class="text-sm text-white mr-1"> {{ $submenu_group }} </span>
                                            </li>
                                        @endif
                                        <li class="mb-1 last:mb-0">
                                            <div class="flex items-center">
                                                <span class="text-lg {{ $submenu['icon'] ?: $menu['icon']  }} mr-1"></span>
                                                <a class="block text-slate-400 hover:text-slate-200 transition duration-200 truncate @if(Request::segments() == $segments){{ '!text-white' }}@endif" href="{{ emt_signedURL($submenu['route']) }}">
                                                    <span class="text-sm font-medium lg:opacity-0 lg:sidebar-expanded:opacity-100 2xl:opacity-100 duration-200">{{ $submenu_name }}</span>
                                                </a>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Expand / collapse button -->
        <div class="pt-3 hidden lg:inline-flex 2xl:hidden justify-end mt-auto">
            <div class="px-3 py-2">
                <button @click="sidebarExpanded = !sidebarExpanded">
                    <span class="sr-only">Expand / collapse sidebar</span>
                    <svg class="w-6 h-6 fill-current sidebar-expanded:rotate-180" viewBox="0 0 24 24">
                        <path class="text-slate-400" d="M19.586 11l-5-5L16 4.586 23.414 12 16 19.414 14.586 18l5-5H7v-2z" />
                        <path class="text-slate-600" d="M3 23H1V1h2z" />
                    </svg>
                </button>
            </div>
        </div>

    </div>
</div>
