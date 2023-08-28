
<x-app.documents buttonsWidth="lg:w-2/3" breadcrumbsWidth="lg:w-1/3">
    @section('buttons')
        <x-search-form :placeholder="__('admin.name_email')" wire:model.debounce.500ms="search" />
        <x-button icon="filter" @click="$dispatch('filtermodal',{open:true})" :hideText="true">
            {{ __('generic.button_filter') }}
        </x-button>
        <x-button icon="excel" color="success" wire:click="excelExport" :hideText="true">
            Excel
        </x-button>
        <x-button icon="user" type="a" href="{{ emt_signedRoute('admin.user.new') }}" :hideText="true">
            {{ __('generic.button_new') }}
        </x-button>
    @endsection
    @section('breadcrumbs')
        <li class="flex">Admin</li>
        <li class="flex las la-braille"></li>
        <li class="flex">{{ trans_choice('generic.users',2) }}</li>
    @endsection
    <div class="overflow-y-auto">
        @if (length($users) > 0)
            <x-table>
                <thead class="text-xs table-header-group font-semibold uppercase text-slate-500 border-t border-b border-slate-200">
                    <tr>
                        <th class="px-2 first:pl-5 last:pr-5 py-3 whitespace-nowrap w-px">
                            <div class="flex items-center">
                                <label class="inline-flex">
                                    <span class="sr-only">Select all</span>
                                    <input type="checkbox" class="form-checkbox" autocomplete="off" x-data="selectAllData()" @click="toggleAllCheckboxes('selected')">
                                </label>
                            </div>
                        </th>
                        <th wire:click="sortBy('name')">
                            @include('/layouts/sorting-icon',['vcField'=>[ __('generic.name'),'name']])
                        </th>
                        <th width="15%" wire:click="sortBy('email')">
                            @include('/layouts/sorting-icon',['vcField'=>['e-mail','email']])
                        </th>
                        <th width="8%">
                            {{ __('admin.type') }}
                        </th>
                        <th width="8%">
                            {{ __('admin.active') }}
                        </th>
                        <th width="15%" wire:click="sortBy('last_login')">
                            @include('/layouts/sorting-icon',['vcField'=>[ __('admin.last_login'),'last_login']])
                        </th>
                        <th width="10%" wire:click="sortBy('created_at')">
                            @include('/layouts/sorting-icon',['vcField'=>[ __('admin.created'),'created_at']])
                        </th>
                    </tr>
                </thead>
                <tbody class=" text text-sm divide-y divide-slate-200 border-b border-slate-200">
                    @foreach($users as $user)
                    <tr wire:dblclick="$emit('openUser',{{ $user ? $user->id : 0 }})">
                        <td class="text-center">
                            <label class="custom-checkbox justify-center">
                                <input type="checkbox" class="form-checkbox" wire:model.defer="selected.{{ $user->id }}" id="selected_{{ $user->id }}">
                                <span></span>
                            </label>
                        </td>
                        <td class="">
                            <a href="{{ emt_signedRoute('admin.users.id', ['id' => $user->id]) }}" class=" text">
                                {{ $user->name }}
                            </a>
                        </td>
                        <td class="">{{ $user->email }}</td>
                        <td class="text-center">{{ ($user->level_name??'') }}</td>
                        <td class="text-center">
                            {{-- <div class="badge {{ $user->active ? 'badge_success':'badge_danger' }} uppercase" wire:click="loginAtUser({{ $user->id }})"> --}}
                            <div class="badge {{ $user->active ? 'badge_success':'badge_danger' }} uppercase">
                                {{ $user->active ? __('generic.true'):__('generic.false') }}
                            </div>
                        </td>
                        <td class="text-center">{{ ($user->last_login) ? $user->last_login->format('d-m-Y H:i:s'):'' }}</td>
                        <td class="text-center">{{ ($user->created_at) ? $user->created_at->format('d-m-Y'):'' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </x-table>
            <x-slot:pagination>
                {{ $users->links('pagination::tailwind') }}
            </x-slot>
        @else
            <div class="h-full">
                <div class="alert bg-primary-300 text-white mt-3 text-center">
                    {{ __('admin.no_users') }}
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
            <x-select label="{{ __('admin.active') }}" query="users_active" id="users_active" name="users_active" placeholder="{{ __('admin.active_yes_no') }}"
                :allowClear="true" wire:model.defer="filter_active" wire:key='filter_active'></x-select>
        </x-slot>
        <x-slot name="buttons">
            <x-button @click="$wire.deleteFilter" icon="delete" :hideText="false">
                {{ ucfirst(__('generic.button_delete')) }}
            </x-button>
            <x-button @click="$wire.filterUsers" icon="filter" :hideText="false">
                {{ ucfirst(__('generic.button_filter')) }}
            </x-button>
        </x-slot>
    </x-modal>
</x-app.documents>

