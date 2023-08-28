<x-app.document buttonsWidth="lg:w-2/3" breadcrumbsWidth="lg:w-1/3">
    @section('buttons')
    @endsection
    @section('breadcrumbs')
        <li class="flex">Admin</li>
        <li class="flex las la-braille"></li>
        <li class="flex"><x-button :hideText="false" type="breadcrumb" href="{{ emt_signedRoute('admin.menus') }}">{{ trans_choice('generic.menus', 2) }}</x-button></li>
        <li class="flex las la-braille"></li>
        <li class="flex">{{ ($menu['description']) ? $menu['description']:__('generic.new') }}</li>
    @endsection
    <div class="flex flex-row lg:flex-nowrap flex-wrap w-full overflow-y-auto h-full flex-shrink">
        <div class="flex card lg:w-5/12 w-full lg:mr-2 mb-2 lg:mb-0">
            <div class="p-4 w-full">
                <div class="flex flex-wrap w-full">
                    @if (auth()->user()->level_id == config('constants.levels.superadmin'))
                        <x-input label="{{ __('generic.name') }}" skin="input_element" :edit="true" classElement="flex-grow w-full" wire:model.defer="menu.description"></x-input>
                    @else
                        <x-input label="{{ __('generic.name') }}" skin="input_element" :edit="false" class="w-full" classElement="flex-grow w-full" :value="$menu->description"></x-input>
                    @endif
                    <x-input label="{{ __('generic.created') }}" class="text-center" skin="input_element" classElement="flex-grow lg:w-2/6 w-full" :edit="false" :value="($menu['created_at']) ? $menu['created_at']->format('d-m-Y H:i'):'*'"></x-input>
                </div>
                @if ((auth()->user()->level_id) == config('constants.levels.superadmin'))
                <div class="flex flex-wrap w-full justify-end">
                    <x-button icon="save" wire:click="saveSchedule()" :hideText="false">
                        {{ __('generic.button_save') }}
                    </x-button>
                </div>
                @endif
            </div>
        </div>
        @if ($menus_id>0 && $menu->route)
        <div class="flex card lg:flex-nowrap flex-wrap lg:w-7/12 w-full">
            <div class="p-4 w-full overflow-y-auto">
                <div class="tabs" x-data="{ active_tab: @entangle('active_tab').defer }">
                    <nav class="tab-nav">
                        <button class="nav-link h5 uppercase" :class="(active_tab == 'users') ? 'active' : ''" @click="active_tab=('users')">
                            {{ trans_choice('generic.users',2) }} <div class="badge badge_success">{{ length($menu_users) }}
                        </button>
                        <button class="nav-link h5 uppercase" :class="(active_tab == 'groups') ? 'active' : ''" @click="active_tab=('groups')">
                            {{ trans_choice('generic.groups',2) }} <div class="badge badge_success">{{ length($menu_groups) }}
                        </button>
                    </nav>
                    <div class="tab-content">
                        <div x-show="active_tab == 'users'" id="users">
                            <div class="flex flex-row w-full p-2">
                                <div class="w-full">
                                    @if ($menus_id>0)
                                        <ul class="w-full">
                                            @foreach ($users as $user)
                                                <li class="bg-white w-full flex flex-nowrap">
                                                    <x-checkbox label="{{ $user->name }}" classElement="flex w-1/2"
                                                        value="{{ $user->id }}" wire:model="menu_users.{{ $user->id }}">
                                                    </x-checkbox>
                                                    <x-checkbox icon="star" classElement="flex w-1/2 flex-row-reverse mr-2"
                                                        value="{{ $user->id }}" wire:model="fmenu_users.{{ $user->id }}">
                                                    </x-checkbox>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div x-show="active_tab == 'groups'" id="groups">
                            <div class="flex flex-row w-full p-2">
                                <div class="w-full">
                                    @if ($menus_id>0)
                                    <ul class="w-full">
                                        @foreach ($groups as $group)
                                            <li class="bg-white w-full flex flex-nowrap">
                                                <x-checkbox label="{{ $group->description }}" classElement="flex w-1/2"
                                                    value="{{ $group->id }}" wire:model="menu_groups.{{ $group->id }}">
                                                </x-checkbox>
                                                <x-checkbox icon="star" classElement="flex w-1/2 flex-row-reverse mr-2"
                                                    value="{{ $group->id }}" wire:model="fmenu_groups.{{ $group->id }}">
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
</x-app.document>
