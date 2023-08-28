<x-app.documents buttonsWidth="lg:w-2/3" breadcrumbsWidth="lg:w-1/3">
    @section('buttons')
        <x-search-form :placeholder="__('generic.name')" wire:model.debounce.500ms="search" />
        <x-button icon="excel" color="success" wire:click="excelExport" :hideText="true">
            Excel
        </x-button>
        @if(session('user_level') == 100)
            <x-button icon="new" type="a" href="{{ emt_signedRoute('admin.permission.new') }}" :hideText="true">
                {{ __('generic.button_new') }}
            </x-button>
        @endif
    @endsection
    @section('breadcrumbs')
        <li class="flex">Admin</li>
        <li class="flex las la-braille"></li>
        <li class="flex">{{ trans_choice('generic.permissions',2) }}</li>
    @endsection
    <div class="overflow-y-auto">
        @if (length($permissions) > 0)
            <x-table>
                <thead class="text-xs table-header-group font-semibold uppercase text-slate-500 border-t border-b border-slate-200">
                    <tr>
                        <th width="15%" wire:click="sortBy('description->{{ app()->getLocale() }}')">
                            @include('/layouts/sorting-icon',['vcField'=>[ __('generic.name'),'description->'.app()->getLocale()]])
                        </th>
                        <th width="8%" wire:click="sortBy('level')">
                            @include('/layouts/sorting-icon',['vcField'=>[ __('admin.level'),'level']])
                        </th>
                        <th width="8%">
                            {{ trans_choice('generic.users', 2) }}
                        </th>
                        <th width="8%">
                            {{ trans_choice('generic.groups',2) }}
                        </th>
                        <th width="10%" wire:click="sortBy('created_at')">
                            @include('/layouts/sorting-icon',['vcField'=>[__('generic.created'),'created_at']])
                        </th>
                    </tr>
                </thead>
                <tbody class=" text text-sm divide-y divide-slate-200 border-b border-slate-200">
                    @foreach ($permissions as $permission)
                        <tr>
                            <td class="">
                                <a href="{{ emt_signedRoute('admin.permissions.id', ['id' => $permission->id]) }}" class="">
                                    {{ $permission->description }}
                                </a>
                            </td>
                            <td class="text-center">{{ $permission->level }}</td>
                            <td class="text-center">{{ length($permission->users) }}</td>
                            <td class="text-center">{{ length($permission->groups) }}</td>
                            <td class="text-center">{{ ($permission->created_at) ?$permission->created_at->format('d-m-Y'):'' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </x-table>
            <x-slot:pagination>
                {{ $permissions->links('pagination::tailwind') }}
            </x-slot>
        @else
        <div class="h-full">
            <div class="alert bg-primary-300 text-white mt-3 text-center">
                {{ __('admin.no_permissions') }}
            </div>
        </div>
        @endif
    </div>
</x-app.documents>
