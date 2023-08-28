<x-app.document buttonsWidth="lg:w-2/3" breadcrumbsWidth="lg:w-1/3">
    @section('buttons')
        @if($groups_id>0 && length($group_users)==0)
            <x-button icon="delete" color="danger" @click="$dispatch('deletemodal', {open:true})" :hideText="true">
                {{ __('generic.button_delete') }}
            </x-button>
        @endif
    @endsection
    @section('breadcrumbs')
        <li class="flex">Admin</li>
        <li class="flex las la-braille"></li>
        <li class="flex"><x-button :hideText="false" type="breadcrumb" href="{{ emt_signedRoute('admin.groups') }}">{{ trans_choice('generic.groups', 2) }}</x-button></li>
        <li class="flex las la-braille"></li>
        <li class="flex">{{ ($group['description']) ? $group['description']:__('generic.new') }}</li>
    @endsection
    <div class="flex flex-row lg:flex-nowrap flex-wrap w-full overflow-y-auto h-full flex-shrink">
        <div class="flex card lg:w-5/12 w-full lg:mr-2 mb-2 lg:mb-0">
            <div class="p-4 w-full">
                <div class="flex flex-wrap w-full">
                    <x-input label="{{ __('generic.name') }}" skin="input_element" :edit="true" classElement="flex-grow w-full" wire:model.defer="group.description"></x-input>

                    <x-select label="{{ __('admin.type') }}" query="levels" :parameters="['parameter1' => session('user_level')]" id="group_level_id" name="group_level_id" placeholder="escoger tipo"
                        :allow-clear="false" skin="single" :multiple="false" wire:model.defer="group_level_id" wire:key='group_level_id' class="flex-grow lg:w-2/6 w-full lg:mr-2"></x-select>

                    <x-input label="{{ __('generic.created') }}" class="text-center" skin="input_element" classElement="flex-grow lg:w-2/6 w-full" :edit="false" :value="($group->created_at) ? $group->created_at->format('d-m-Y H:i'):'*'"></x-input>
                </div>
                <div class="flex flex-wrap w-full justify-end">
                    <x-button icon="save" wire:click="saveGroup()" :hideText="false">
                        {{ __('generic.button_save') }}
                    </x-button>
                </div>
            </div>
        </div>
        @if ($groups_id>0)
        <div class="flex card lg:flex-nowrap flex-wrap lg:w-7/12 w-full">
            <div class="p-4 w-full overflow-y-auto">
                <div class="tabs" x-data="{ active_tab: @entangle('active_tab').defer }">
                    <nav class="tab-nav">
                        <input type="hidden" x-model="active_tab">
                        <button class="nav-link h5 uppercase" :class="(active_tab == 'users') ? 'active' : ''" @click="active_tab=('users')">
                            {{ trans_choice('generic.users',2) }} <div class="badge badge_success">{{ length($group_users) }}
                        </button>
                        <button class="nav-link h5 uppercase" :class="(active_tab == 'menus') ? 'active' : ''" @click="active_tab=('menus')">
                            {{ trans_choice('generic.menus',2) }} <div class="badge badge_success">{{ length($group_menus) }}
                        </button>
                        <button class="nav-link h5 uppercase" :class="(active_tab == 'permissions') ? 'active' : ''" @click="active_tab=('permissions')">
                            {{ trans_choice('generic.permissions',2) }} <div class="badge badge_success">{{ length($group_permissions) }}
                        </button>
                    </nav>
                    <div class="tab-content">
                        <div x-show="active_tab == 'users'" id="users">
                            <div class="flex flex-row w-full p-2">
                                <div class="w-full">
                                    @if ($groups_id>0)
                                        <ul class="w-full">
                                            @foreach ($users as $user)
                                                <li>
                                                    <x-checkbox label="{{ $user->name }}" class="flex-grow lg:w-1/2 w-full lg:mr-2"
                                                        value="{{ $user->id }}" wire:model="group_users.{{ $user->id }}">
                                                    </x-checkbox>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div x-show="active_tab == 'menus'" id="menus">
                            <div class="flex flex-row w-full p-2">
                                <div class="w-full">
                                    @if ($groups_id>0)
                                    <ul class="w-full">
                                        @foreach ($menus as $id => $menu)
                                            @php
                                                $vcDescMenu = json_decode($menu['description'],true);
                                                $vcDescMenu = $vcDescMenu[app()->getLocale()]??$vcDescMenu[config('app.fallback_locale')];
                                            @endphp
                                            <li class="bg-gray-300">
                                                <i class="h-2 p-2 {{ $menu['icon'] }} la-lg"></i><span class="font-bold">{{ $vcDescMenu }}</span>
                                                @if (length($menu['submenu'])>0)
                                                    <ul class="w-full bg-white">
                                                        @foreach ($menu['submenu'] as $id2 => $submenu)
                                                            @php
                                                                $vcDescSubmenu = json_decode($submenu['description'],true);
                                                                $vcDescSubmenu = $vcDescSubmenu[app()->getLocale()]??$vcDescSubmenu[config('app.fallback_locale')];
                                                            @endphp
                                                            <li class="bg-white w-full flex flex-nowrap">
                                                                <x-checkbox label="{{ $vcDescSubmenu }}" classElement="flex w-1/2"
                                                                    value="{{ $submenu['permission']['id'] }}" wire:model="group_menus.{{ $submenu['permission']['id'] }}">
                                                                </x-checkbox>
                                                                <x-checkbox icon="star" classElement="flex w-1/2 flex-row-reverse mr-2"
                                                                    value="{{ $submenu['permission']['id'] }}" wire:model="group_fmenus.{{ $submenu['permission']['id'] }}">
                                                                </x-checkbox>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div x-show="active_tab == 'permissions'" id="permissions">
                            <div class="flex flex-row w-full p-2">
                                <div class="w-full">
                                    @if ($groups_id>0)
                                    <ul class="w-full">
                                        @foreach ($permissions as $permission)
                                            <li>
                                                <x-checkbox label="{{ $permission->description }}" class="flex-grow lg:w-1/2 w-full lg:mr-2"
                                                    value="{{ $permission->id }}" wire:model="group_permissions.{{ $permission->id }}">
                                                </x-checkbox>
                                            </li>
                                        @endforeach
                                    </ul>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

    {{-- Delete group Modal --}}
    <x-modal x-data="{ open: false }" @deletemodal.window="open=event.detail.open;" maxWidth="max-w-2xl" :btnCancel="false" :diposable="false">
        <x-slot name="title">
            {{ __('admin.delete_group') }}
        </x-slot>
        <x-slot name="content">
            {{ __('generic.sure') }}
        </x-slot>
        <x-slot name="buttons">
            <x-button @click="$wire.confirmDelete(true)" :hideText="false" icon="accept">
                {{ __('generic.button_accept') }}
            </x-button>
            <x-button @click="$wire.confirmDelete(false)" :hideText="false" icon="cancel">
                {{ __('generic.button_cancel') }}
            </x-button>
        </x-slot>
    </x-modal>
    {{-- Downgrade modal --}}
    <x-modal x-data="{ open: false }" @upgrademodal.window="open=event.detail.open;" maxWidth="max-w-2xl" :btnCancel="false" :diposable="false">
        <x-slot name="title">
            {{ __('admin.upgrade_group') }}
        </x-slot>
        <x-slot name="content">
            {{ __('admin.upgrade_group_info') }}
        </x-slot>
        <x-slot name="buttons">
            <x-button @click="$wire.confirmSave(true)" :hideText="false" icon="accept">
                {{ __('generic.button_accept') }}
            </x-button>
            <x-button @click="$wire.confirmSave(false)" :hideText="false" icon="cancel">
                {{ __('generic.button_cancel') }}
            </x-button>
        </x-slot>
    </x-modal>
    {{-- Downgrade modal --}}
    <x-modal x-data="{ open: false }" @downgrademodal.window="open=event.detail.open;" maxWidth="max-w-2xl" :btnCancel="false" :diposable="false">
        <x-slot name="title">
            {{ __('admin.downgrade_group') }}
        </x-slot>
        <x-slot name="content">
            {{ __('admin.downgrade_group_info') }}
        </x-slot>
        <x-slot name="buttons">
            <x-button @click="$wire.confirmSave(true)" :hideText="false" icon="accept">
                {{ __('generic.button_accept') }}
            </x-button>
            <x-button @click="$wire.confirmSave(false)" :hideText="false" icon="cancel">
                {{ __('generic.button_cancel') }}
            </x-button>
        </x-slot>
    </x-modal>
</x-app.document>
