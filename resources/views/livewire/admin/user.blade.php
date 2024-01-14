
<x-app.document buttonsWidth="lg:w-2/3" breadcrumbsWidth="lg:w-1/3">
    {{-- @section('buttons')
        <x-button icon="save" wire:click="saveUser()" :hideText="true">
            {{ __('generic.button_save') }}
        </x-button>
    @endsection --}}
    @section('breadcrumbs')
        <li class="flex">Admin</li>
        <li class="flex las la-braille"></li>
        <li class="flex"><x-button :hideText="false" type="breadcrumb" href="{{ emt_signedRoute('admin.users') }}">{{ trans_choice('generic.users', 2) }}</x-button></li>
        <li class="flex las la-braille"></li>
        <li class="flex">{{ ($user->id) ? $user->name : __('generic.new') }}</li>
    @endsection
    <div class="flex flex-row lg:flex-nowrap flex-wrap w-full overflow-y-auto h-full flex-shrink">
        <div class="flex card lg:w-5/12 w-full lg:mr-2 mb-2 lg:mb-0">
            <div class="p-4 w-full">
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-input label="{{ __('generic.name') }}" skin="input_element" :edit="true" classElement="flex-grow lg:w-4/6 w-full lg:mr-2" wire:model.defer="user.name"></x-input>
                    <x-select label="{{ __('admin.type') }}" query="levels" :parameters="['parameter1' => session('user_level')]" id="user_level_id" name="user_level_id" placeholder="escoger tipo"
                        :allow-clear="false" skin="single" :multiple="false" wire:model.defer="user_level_id" wire:key='user_level_id' class="flex-grow lg:w-2/6 w-full"></x-select>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-input label="Email" skin="input_element" classElement="flex-grow lg:w-4/6 w-full lg:mr-2" wire:model.defer="user.email"></x-input>
                    <x-input label="{{ __('generic.created') }}" class="text-center" skin="input_element" classElement="flex-grow lg:w-2/6 w-full" :edit="false" :value="($user->created_at) ? $user->created_at->format('d-m-Y H:i'):'*'"></x-input>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-checkbox label="{{ __('admin.commission_on_invoices') }}" type="switch" class="" classElement="lg:w-1/3 flex-grow lg:mr-2" value="1" wire:model.defer="user.commission_on_invoices"></x-checkbox>
                    <x-checkbox label="{{ __('admin.active') }}" type="switch" class="" classElement="lg:w-1/3 flex-grow" value="1" wire:model.defer="user.active"></x-checkbox>
                </div>
                <div class="flex flex-wrap w-full justify-end">
                    <x-button icon="save" wire:click="saveUser()" :hideText="false">
                        {{ __('generic.button_save') }}
                    </x-button>
                </div>
            </div>
        </div>
        @if ($users_id>0)
        <div class="flex card lg:flex-nowrap flex-wrap lg:w-7/12 w-full">
            <div class="p-4 w-full overflow-y-auto">
                <div class="tabs" x-data="{ active_tab: @entangle('active_tab').defer }">
                    <nav class="tab-nav">
                        <input type="hidden" x-model="active_tab">
                        <button class="nav-link h5 uppercase" :class="(active_tab == 'groups') ? 'active' : ''" @click="active_tab=('groups')">
                            {{ trans_choice('generic.groups',2) }} <div class="badge badge_success">{{ length($user_groups) }}
                        </button>
                        <button class="nav-link h5 uppercase" :class="(active_tab == 'menus') ? 'active' : ''" @click="active_tab=('menus')">
                            {{ trans_choice('generic.menus',2) }} <div class="badge badge_success">{{ length($user_menus) }}
                        </button>
                        <button class="nav-link h5 uppercase" :class="(active_tab == 'permissions') ? 'active' : ''" @click="active_tab=('permissions')">
                            {{ trans_choice('generic.permissions',2) }} <div class="badge badge_success">{{ length($user_permissions) }}
                        </button>
                    </nav>
                    <div class="tab-content">
                        <div x-show="active_tab == 'groups'" id="groups">
                            <div class="flex flex-row w-full p-2">
                                <div class="w-full">
                                    @if ($users_id>0)
                                        <ul class="w-full">
                                            @foreach ($roles as $rol)
                                                <li>
                                                    <x-checkbox label="{{ $rol->description }}" class="flex-grow lg:w-1/2 w-full lg:mr-2"
                                                        value="{{ $rol->id }}" wire:model="user_groups.{{ $rol->id }}">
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
                                    @if ($users_id>0)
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
                                                                <x-checkbox label="{{ $vcDescSubmenu }}" classElement="flex w-2/3"
                                                                    value="{{ $submenu['permission']['id'] }}" wire:model="user_menus.{{ $submenu['permission']['id'] }}">
                                                                </x-checkbox>
                                                                <x-checkbox icon="star" classElement="flex w-1/3 flex-row-reverse mr-2"
                                                                    value="{{ $submenu['permission']['id'] }}" wire:model="user_fmenus.{{ $submenu['permission']['id'] }}">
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
                                    @if ($users_id>0)
                                    <ul class="w-full">
                                        @foreach ($permissions as $permission)
                                            <li>
                                                <x-checkbox label="{{ $permission->description }}" class="flex-grow lg:w-1/2 w-full lg:mr-2"
                                                    value="{{ $permission->id }}" wire:model="user_permissions.{{ $permission->id }}">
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

    {{-- Filter modal --}}
    <x-modal x-data="{ open: false }" @downgrademodal.window="open=event.detail.open;" maxWidth="max-w-2xl" :btnCancel="false" :diposable="false">
        <x-slot name="title">
            {{ __('admin.downgrade_user') }}
        </x-slot>
        <x-slot name="content">
            {{ __('admin.downgrade_user_info') }}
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
