<x-app.documents buttonsWidth="lg:w-2/3" breadcrumbsWidth="lg:w-1/3">
    @section('buttons')
        <x-search-form :placeholder="__('generic.name')" wire:model.debounce.500ms="search" />
        <x-button icon="filter" @click="$dispatch('filtermodal',{open:true})" :hideText="true">
            {{ __('generic.button_filter') }}
        </x-button>
        <x-button icon="excel" color="success" wire:click="excelExport" :hideText="true">
            Excel
        </x-button>
        <x-button icon="users" type="a" href="{{ emt_signedRoute('admin.group.new') }}" :hideText="true">
            {{ __('generic.button_new') }}
        </x-button>
    @endsection
    @section('breadcrumbs')
        <li class="flex">Admin</li>
        <li class="flex las la-braille"></li>
        <li class="flex">{{ trans_choice('generic.groups',2) }}</li>
    @endsection
    <div class="overflow-y-auto">
        @if (length($groups) > 0)
            <x-table>
                <thead class="text-xs table-header-group font-semibold uppercase text-slate-500 border-t border-b border-slate-200">
                    <tr>
                        <th width="8%" wire:click="sortBy('roles.description->{{ app()->getLocale() }}')">
                            @include('/layouts/sorting-icon',['vcField'=>[ __('generic.name'),'roles.description->'.app()->getLocale()]])
                        </th>
                        <th width="8%">
                            {{ __('admin.type') }}
                        </th>
                        <th width="8%">
                            {{ __('generic.components') }}
                        </th>
                        <th width="10%" wire:click="sortBy('created_at')">
                            @include('/layouts/sorting-icon',['vcField'=>[__('generic.created'),'created_at']])
                        </th>
                    </tr>
                </thead>
                <tbody class=" text text-sm divide-y divide-slate-200 border-b border-slate-200">
                    @foreach ($groups as $group)
                        <tr>
                            <td class="">
                                <a href="{{ emt_signedRoute('admin.groups.id', ['id' => $group->id]) }}" class=" text">
                                    {{ $group->description }}
                                </a>
                            </td>
                            <td class="text-center">{{ $group->level->name }}</td>
                            <td class="text-center">{{ $group->users_number }}</td>
                            <td class="text-center">{{ ($group->created_at) ?$group->created_at->format('d-m-Y'):'' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </x-table>
            <x-slot:pagination>
                {{ $groups->links('pagination::tailwind') }}
            </x-slot>
        @else
        <div class="h-full">
            <div class="alert bg-primary-300 text-white mt-3 text-center">
                {{ __('admin.no_groups') }}
            </div>
        </div>
        @endif
    </div>
    {{-- Filter modal --}}
    <x-modal x-data="{ open: false }" @filtermodal.window="open=event.detail.open;" maxWidth="max-w-2xl" :btnCancel="false">
        <x-slot name="title">
            {{ __('generic.filter') }}
        </x-slot>
        <x-slot name="content">
            <x-select label="{{ __('admin.type') }}" query="levels" :parameters="['parameter1'=> session('user_level') ]" id="filter_levels" name="filter_levels[]" placeholder="{{ __('admin.choose_type') }}"
                :allowClear="true" :multiple="true" wire:model.defer="filter_levels" wire:key='filter_levels'></x-select>
        </x-slot>
        <x-slot name="buttons">
            <x-button @click="$wire.deleteFilter" icon="delete" :hideText="false">
                {{ ucfirst(__('generic.button_delete')) }}
            </x-button>
            <x-button @click="$wire.filterGroups" icon="filter" :hideText="false">
                {{ ucfirst(__('generic.button_filter')) }}
            </x-button>
        </x-slot>
    </x-modal>
</x-app.documents>
