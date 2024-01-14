<div >
    <div class="flex flex-row flex-wrap w-full my-2">
        <div class="flex gap-x-2 items-center justify-end w-full">
            <x-search-form :placeholder="__('admin.name')" wire:model.debounce.500ms="search_account" />
            <x-button icon="excel" color="success" wire:click="excelExport" :hideText="true">
                Excel
            </x-button>
            <x-button icon="new" @click="$wire.emit('setAccount', null)" :hideText="true">
                {{ __('generic.button_new') }}
            </x-button>
        </div>
    </div>
    @if (length($accounts) > 0)
        <x-table>
            <thead>
                <tr>
                    <th width="10%" wire:click="sortBy('banks_accounts.name')">
                        @include('/layouts/sorting-icon',['vcField'=>[ __('generic.name'),'banks_accounts.name']])
                    </th>
                    <th width="10%" wire:click="sortBy('bank')">
                        @include('/layouts/sorting-icon',['vcField'=>[ __('admin.bank'),'bank']])
                    </th>
                    <th width="15%" wire:click="sortBy('banks_accounts.iban')">
                        @include('/layouts/sorting-icon',['vcField'=>['IBAN','banks_accounts.iban']])
                    </th>
                    <th width="8%">
                        {{ __('generic.active') }}
                    </th>
                    <th width="8%">
                        {{ __('generic.default') }}
                    </th>
                    <th width="8%"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($accounts as $account)
                    <tr>
                        <td class="cursor-pointer" @click="$wire.emit('setAccount', {{ $account->id }})">{{ $account->name }}</td>
                        <td class="">{{ $account->bank }}</td>
                        <td class="text-center">{{ $account->iban }}</td>
                        <td class="text-center">
                            <div class="badge {{ $account->active ? 'badge_success':'badge_danger' }} uppercase">
                                {{ $account->active ? __('generic.true'):__('generic.false') }}
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="badge {{ $account->default ? 'badge_success':'badge_danger' }} uppercase">
                                {{ $account->default ? __('generic.true'):__('generic.false') }}
                            </div>
                        </td>
                        <td class="text-center">
                            <x-button icon="delete" color="danger" wire:click="deleteBAccount({{ $account->id }})" wire:key="delete_{{ $account->id }}"></x-button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-table>
        <div class="flex-shrink-0 flex gap-4 mb-1 mt-auto">
            <div class="flex-grow">
                {{ $accounts->links('pagination::tailwind') }}
            </div>
        </div>

        {{-- <div class="flex-shrink-0 flex gap-4 mb-1">
            <div class="flex-grow">
                {{ $accounts->links() }}
            </div>
        </div> --}}
    @else
        <div class="h-full">
            <div class="alert bg-primary-300 text-white mt-3 text-center">
                {{ __('admin.no_accounts') }}
            </div>
        </div>
    @endif

    {{-- Accounts modal --}}
    <x-modal x-data="{ open: false }" @editaccountmodal.window="open=event.detail.open;" maxWidth="max-w-2xl" :btnCancel="true" :diposable="false">
        <x-slot name="title">
            {{ __('admin.edit_townhall_account') }}
        </x-slot>
        <x-slot name="content">
            <div class="flex xl:flex-nowrap flex-wrap w-full">
                <x-input label="{{ __('admin.bank') }}" skin="input_element" :edit="true" classElement="flex-grow lg:w-1/2 w-full lg:mr-2" wire:model.defer="account_to_edit.bank"></x-input>
                <x-input label="{{ __('admin.name') }}" skin="input_element" :edit="true" classElement="flex-grow lg:w-1/2 w-full" wire:model.defer="account_to_edit.name"></x-input>
            </div>
            <div class="flex xl:flex-nowrap flex-wrap w-full">
                <x-input label="{{ __('generic.address') }}" skin="input_element" :edit="true" classElement="flex-grow w-full" wire:model.defer="account_to_edit.address"></x-input>
            </div>
            <div class="flex xl:flex-nowrap flex-wrap w-full">
                <x-input label="IBAN" skin="input_element" :edit="true" classElement="flex-grow lg:w-6/12 w-full lg:mr-2" wire:model.defer="account_to_edit.iban"></x-input>
                <x-checkbox label="{{ __('generic.active') }}" type="switch" classElement="flex-grow lg:w-3/12 w-full h-12 lg:mr-2" value="1" wire:model.defer="account_to_edit.active"></x-checkbox>
                <x-checkbox label="{{ __('generic.default') }}" type="switch" classElement="flex-grow lg:w-3/12 w-full h-12" value="1" wire:model.defer="account_to_edit.default"></x-checkbox>
            </div>
        </x-slot>
        <x-slot name="buttons">
            <x-button @click="$wire.saveAccount(true)" :hideText="false" icon="save">
                {{ __('generic.button_save') }}
            </x-button>
        </x-slot>
    </x-modal>
     {{-- Delete account Modal --}}
     <x-modal x-data="{ open: false }" @deletemodal.window="open=event.detail.open;" maxWidth="max-w-lg" :btnCancel="true" :diposable="true">
        <x-slot name="title">
            {{ __('admin.delete_bank_account') }} {{ ($account_to_delete) ? $account_to_delete->name : '' }}
        </x-slot>
        <x-slot name="content">
            {{ __('generic.sure') }}
        </x-slot>
        <x-slot name="buttons">
            <x-button wire:click="confirmDelete(true)" :hideText="false" icon="accept">
                {{ __('generic.button_accept') }}
            </x-button>
        </x-slot>
    </x-modal>
</div>
