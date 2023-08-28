<x-app-layout>
    <div class="flex h-[calc(100vh-5.5rem)]">
        <div class="flex flex-col overflow-y-auto h-full w-full">
            {{-- <div class="grid grid-cols-12 gap-5 mb-5">
                <a href="" class="col-span-6 sm:col-span-6 xl:col-span-3 shadow-lg rounded-sm border border-slate-200" target="_self">
                    <div class="w-full bg-white text-center pb-5 rounded-sm lg:transform hover:scale-110 hover:shadow-lg transition-transform duration-200">
                        <i class="la la-key text-5xl text-primary"></i>
                        <p class="mt-2">Noticias</p>
                    </div>
                </a>
                <a href="" class="col-span-6 sm:col-span-6 xl:col-span-3 shadow-lg rounded-sm border border-slate-200" target="_self">
                    <div class="w-full bg-white text-center pb-5 rounded-sm lg:transform hover:scale-110 hover:shadow-lg transition-transform duration-200">
                        <i class="la la-key text-5xl text-primary"></i>
                        <p class="mt-2">Enlaces de interés</p>
                    </div>
                </a>
            </div> --}}
            <div class="grid grid-cols-12 gap-5">
                <!-- Actions -->
                @foreach ($favorites as $favorite)
                    @php
                        $vcDescFav = json_decode($favorite['description'],true);
                        $vcDescFav = $vcDescFav[app()->getLocale()]??$vcDescFav[config('app.fallback_locale')];
                    @endphp
                    @foreach ($favorite['submenu'] as $submenu)
                        @php
                            $vcDescSubmenu = json_decode($submenu['description'],true);
                            $vcDescSubmenu = $vcDescSubmenu[app()->getLocale()]??$vcDescSubmenu[config('app.fallback_locale')];
                            $vcURL = ($submenu['type']=='url') ? $submenu['route'] : emt_signedURL($submenu['route']);
                        @endphp
                        <a href="{{ $vcURL }}" class="col-span-6 sm:col-span-6 xl:col-span-3 shadow-lg rounded-sm border border-slate-200" target="{{ ($submenu['type']=='url') ? '_blank':'_self' }}">
                            <div class="w-full bg-white text-center pb-5 rounded-sm lg:transform hover:scale-110 hover:shadow-lg transition-transform duration-200">
                                <div class="flex flex-col h-full p-5">{{ $vcDescFav }}</div>
                                <i class="{{ ($submenu['icon']) ? $submenu['icon'] : $favorite['icon'] }} text-5xl text-primary"></i>
                                <p class="mt-2">{{ $vcDescSubmenu }}</p>
                            </div>
                        </a>
                    @endforeach
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
