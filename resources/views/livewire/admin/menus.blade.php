@php
    $isSuperadmin = (auth()->user()->level_id == config('constants.levels.superadmin'));
@endphp
<x-app.documents buttonsWidth="lg:w-2/3" breadcrumbsWidth="lg:w-1/3">
    @section('buttons')
        {{-- <x-search-form :placeholder="__('generic.name')" wire:model.debounce.500ms="search" /> --}}
        @if ($isSuperadmin)
        <x-button icon="excel" color="success" wire:click="excelExport" :hideText="true">
            Excel
        </x-button>
        <x-button icon="new" type="a" href="{{ emt_signedRoute('admin.menu.new') }}" :hideText="true">
            {{ __('generic.button_new') }}
        </x-button>
        @endif
    @endsection
    @section('breadcrumbs')
        <li class="flex">Admin</li>
        <li class="flex las la-braille"></li>
        <li class="flex">{{ trans_choice('generic.menus',2) }}</li>
    @endsection
    <div class="overflow-y-auto">
        @if (length($menus) > 0)
            <x-table>
                <thead class="text-xs table-header-group font-semibold uppercase text-slate-500 border-t border-b border-slate-200">
                    <tr>
                        <th width="15%">
                            {{ __('generic.description') }}
                        </th>
                        <th width="8%">
                            {{ trans_choice('generic.users', 2) }}
                        </th>
                        <th width="8%">
                            {{ trans_choice('generic.groups',2) }}
                        </th>
                        <th width="10%">
                            {{ __('generic.created') }}
                        </th>
                    </tr>
                </thead>
                <tbody class=" text text-sm divide-y divide-slate-200 border-b border-slate-200">
                    @foreach ($menus as $menu)
                        <tr class=" bg-gray-200">
                            <td colspan="3" class="">
                                @if ($isSuperadmin)
                                    <a href="{{ emt_signedRoute('admin.menus.id', ['id' => $menu['id']]) }}" class=" text-base">
                                        {{ $menu['description'] }}
                                    </a>
                                @else
                                    <a class=" text-base">
                                        {{ $menu['description'] }}
                                    </a>
                                @endif
                            </td>
                            {{-- <td class="text-center">{{ length($menu['users']) }}</td>
                            <td class="text-center">{{ length($menu['groups']) }}</td> --}}
                            <td class="text-center">{{ ($menu['created_at']) ? $menu['created_at']->format('d-m-Y'):'' }}</td>
                        </tr>
                        @foreach ($menu['submenu'] as $submenu)
                            <tr>
                                <td class="">
                                    <a href="{{ emt_signedRoute('admin.menus.id', ['id' => $submenu['id']]) }}" class="">
                                        {{ $submenu['description'] }}
                                    </a>
                                </td>
                                <td class="text-center">{{ length($submenu['users']) }}</td>
                                <td class="text-center">{{ length($submenu['groups']) }}</td>
                                <td class="text-center">{{ ($submenu['created_at']) ? $submenu['created_at']->format('d-m-Y'):'' }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </x-table>
        @else
        <div class="h-full">
            <div class="alert bg-primary-300 text-white mt-3 text-center">
                {{ __('admin.no_menus') }}
            </div>
        </div>
        @endif
    </div>
</x-app.documents>
