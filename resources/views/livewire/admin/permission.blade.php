<x-app.document buttonsWidth="lg:w-2/3" breadcrumbsWidth="lg:w-1/3">
    @section('buttons')
        @if($permissions_id>0 && session('user_level') == 100)
            <x-button icon="delete" color="danger" @click="$dispatch('deletemodal', {open:true})" :hideText="true">
                {{ __('generic.button_delete') }}
            </x-button>
        @endif
    @endsection
    @section('breadcrumbs')
        <li class="flex">Admin</li>
        <li class="flex las la-braille"></li>
        <li class="flex"><x-button :hideText="false" type="breadcrumb" href="{{ emt_signedRoute('admin.permissions') }}">{{ trans_choice('generic.permissions', 2) }}</x-button></li>
        <li class="flex las la-braille"></li>
        <li class="flex">{{ ($permission['description']) ? $permission['description']:__('generic.new') }}</li>
    @endsection
    <div class="flex flex-row lg:flex-nowrap flex-wrap w-full overflow-y-auto h-full flex-shrink">
        <div class="flex card lg:w-5/12 w-full lg:mr-2 mb-2 lg:mb-0">
            <div class="p-4 w-full">
                <div class="flex flex-wrap w-full">
                    @if(session('user_level') == 100)
                        <x-input label="{{ __('generic.name') }}" skin="input_element" :edit="true" classElement="flex-grow w-full" wire:model.defer="permission.name"></x-input>
                        <x-input label="{{ __('generic.description') }}" skin="input_element" :edit="true" classElement="flex-grow w-full" wire:model.defer="permission.description"></x-input>
                        <x-input label="{{ __('admin.level') }}" skin="input_element" :edit="true" classElement="flex-grow lg:w-2/6 w-full lg:mr-2" wire:model.defer="permission.level"></x-input>
                    @else
                        <x-input label="{{ __('generic.name') }}" skin="input_element" :edit="false" classElement="flex-grow w-full" :value="$permission->name"></x-input>
                        <x-input label="{{ __('generic.description') }}" skin="input_element" :edit="false" classElement="flex-grow w-full" :value="$permission->description"></x-input>
                        <x-input label="{{ __('admin.level') }}" skin="input_element" :edit="false" classElement="flex-grow lg:w-2/6 w-full lg:mr-2" :value="$permission->level"></x-input>
                    @endif
                    <x-input label="{{ __('generic.created') }}" class="text-center" skin="input_element" classElement="flex-grow lg:w-2/6 w-full" :edit="false" :value="($permission['created_at']) ? $permission['created_at']->format('d-m-Y H:i'):'*'"></x-input>
                </div>
                <div class="flex flex-wrap w-full justify-end">
                    <x-button icon="save" wire:click="savePermission()" :hideText="false">
                        {{ __('generic.button_save') }}
                    </x-button>
                </div>
            </div>
        </div>
        @if ($permissions_id>0)
        <div class="flex card lg:flex-nowrap flex-wrap lg:w-7/12 w-full">
            <div class="p-4 w-full overflow-y-auto">
                <div class="tabs" x-data="{ active_tab: @entangle('active_tab').defer }">
                    <nav class="tab-nav">
                        <input type="hidden" x-model="active_tab">
                        <button class="nav-link h5 uppercase" :class="(active_tab == 'users') ? 'active' : ''" @click="active_tab=('users')">
                            {{ trans_choice('generic.users',2) }} <div class="badge badge_success">{{ length($permission_users) }}
                        </button>
                        <button class="nav-link h5 uppercase" :class="(active_tab == 'groups') ? 'active' : ''" @click="active_tab=('groups')">
                            {{ trans_choice('generic.groups',2) }} <div class="badge badge_success">{{ length($permission_groups) }}
                        </button>
                    </nav>
                    <div class="tab-content">
                        <div x-show="active_tab == 'users'" id="users">
                            <div class="flex flex-row w-full p-2">
                                <div class="w-full">
                                    @if ($permissions_id>0)
                                        <ul class="w-full">
                                            @foreach ($users as $user)
                                                <li>
                                                    <x-checkbox label="{{ $user->name }}" class="flex-grow lg:w-1/2 w-full lg:mr-2"
                                                        value="{{ $user->id }}" wire:model="permission_users.{{ $user->id }}">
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
                                    @if ($permissions_id>0)
                                    <ul class="w-full">
                                        @foreach ($groups as $group)
                                            <li>
                                                <x-checkbox label="{{ $group->description }}" class="flex-grow lg:w-1/2 w-full lg:mr-2"
                                                    value="{{ $group->id }}" wire:model="permission_groups.{{ $group->id }}">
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

    {{-- Delete permission Modal --}}
    <x-modal x-data="{ open: false }" @deletemodal.window="open=event.detail.open;" maxWidth="max-w-2xl" :btnCancel="false" :diposable="false">
        <x-slot name="title">
            {{ __('admin.delete_permission') }}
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
            {{ __('admin.upgrade_permission') }}
        </x-slot>
        <x-slot name="content">
            {{ __('admin.upgrade_permission_info') }}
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
            {{ __('admin.downgrade_permission') }}
        </x-slot>
        <x-slot name="content">
            {{ __('admin.downgrade_permission_info') }}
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
