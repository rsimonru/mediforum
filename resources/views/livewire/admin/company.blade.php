<x-app.document buttonsWidth="lg:w-2/3" breadcrumbsWidth="lg:w-1/3">
    @section('breadcrumbs')
        <li class="flex">Admin</li>
        <li class="flex las la-braille"></li>
        <li class="flex"><x-button :hideText="false" type="breadcrumb" href="{{ emt_signedRoute('admin.companies') }}">{{ trans_choice('admin.companies', 2) }}</x-button></li>
        <li class="flex las la-braille"></li>
        <li class="flex">{{ ($company->id) ? $company->name : __('generic.new') }}</li>
    @endsection

    <div class="flex flex-row lg:flex-nowrap flex-wrap w-full overflow-y-auto h-full flex-shrink">
        <div class="flex card w-full mb-2 lg:mb-0">
            <div class="p-4 w-full">
                <div class="tabs" x-data="{ active_tab: @entangle('active_tab').defer }">
                    <nav class="tab-nav">
                        <input type="hidden" x-model="active_tab">
                        <button class="nav-link h5 uppercase" :class="(active_tab == 'general') ? 'active' : ''" @click="active_tab=('general')">
                            {{ __('admin.general') }}
                        </button>
                        <button class="nav-link h5 uppercase" :class="(active_tab == 'accounts') ? 'active' : ''" @click="active_tab=('accounts')">
                            {{ __('admin.accounts') }}
                        </button>
                    </nav>
                    <div class="tab-content">
                        <div x-show="active_tab == 'general'" id="general">
                            <div class="flex lg:flex-nowrap flex-wrap w-full mb-2 items-end">
                                @if ($company->id>0)
                                    <div class="flex w-1/4 lg:mr-2 h-24 justify-center">
                                        <img src="/storage/companies/{{ $company->id }}/logo_gran.png" class="flex flex-wrap">
                                    </div>
                                    <label class="inline-flex items-center border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest focus:outline-none
                                        focus:ring-2 focus:ring-offset-2 transition ease-in-out duration-150 px-4 py-2 h-8 bg-primary-800 hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:ring-indigo-500"
                                        @click="$dispatch('uploadmodal', {open:true})">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <span class="ml-2 font-semibold text-xs uppercase">{{ __('admin.upload_logo') }}</span>
                                        <input type="file" wire:model="logo" class="hidden" accept="image/*">
                                    </label>
                                @endif
                            </div>
                            <div class="flex lg:flex-nowrap flex-wrap w-full">
                                <x-input label="{{ __('admin.name') }}" skin="input_element" :edit="true" classElement="flex-grow lg:w-3/12 w-full lg:mr-2" wire:model.defer="company.name"></x-input>
                                <x-input label="{{ __('generic.legal_form') }}" skin="input_element" :edit="true" classElement="flex-grow lg:w-4/12 w-full lg:mr-2" wire:model.defer="company.legal_form"></x-input>
                                <x-input label="{{ __('generic.vat') }}" skin="input_element" :edit="true" classElement="flex-grow lg:w-3/12 w-full lg:mr-2" wire:model.defer="company.vat"></x-input>
                                <x-input label="{{ __('admin.code') }}" skin="input_element" :edit="true" classElement="flex-grow lg:w-1/12 w-full lg:mr-2" wire:model.defer="company.code"></x-input>
                                <x-checkbox label="{{ __('admin.active') }}" type="switch" class="w-full" classElement="flex-grow lg:w-1/12 w-full" value="1" wire:model.defer="company.active"></x-checkbox>
                            </div>
                            <div class="flex lg:flex-nowrap flex-wrap w-full">
                                <x-input label="{{ __('admin.web_url') }}" skin="input_element" :edit="true" classElement="flex-grow lg:w-1/3 w-full lg:mr-2" wire:model.defer="company.web_url"></x-input>
                                <x-input label="{{ __('admin.notification_email') }}" skin="input_element" :edit="true" classElement="flex-grow lg:w-1/3 w-full lg:mr-2" wire:model.defer="company.email"></x-input>
                                <x-input label="{{ __('admin.phone') }}" skin="input_element" :edit="true" classElement="flex-grow lg:w-1/3 w-full" wire:model.defer="company.phone"></x-input>
                            </div>
                            <div class="flex lg:flex-nowrap flex-wrap w-full">
                                <x-input label="{{ __('generic.address') }}" skin="input_element" :edit="true" classElement="flex-grow lg:w-4/12 w-full lg:mr-2" wire:model.defer="company.address"></x-input>
                                <x-input label="{{ __('generic.town') }}" skin="input_element" :edit="true" classElement="flex-grow lg:w-3/12 w-full lg:mr-2" wire:model.defer="company.town"></x-input>
                                <x-input label="{{ __('generic.province') }}" skin="input_element" :edit="true" classElement="flex-grow lg:w-3/12 w-full lg:mr-2" wire:model.defer="company.province"></x-input>
                                <x-input label="{{ __('generic.zip') }}" skin="input_element" :edit="true" classElement="flex-grow lg:w-2/12 w-full" wire:model.defer="company.zip"></x-input>
                            </div>
                            <div class="flex lg:flex-nowrap flex-wrap w-full">
                                <x-input label="{{ __('admin.certificate') }}" skin="input_element" type="file" :edit="true" classElement="flex-grow lg:w-6/12 w-full lg:mr-2" wire:model.defer="certificate"></x-input>
                                <x-input label="{{ __('admin.certificate_password') }}" type="password" id="certificate_password" skin="input_element" :edit="true" classElement="flex-grow lg:w-6/12 w-full lg:mr-2" wire:model.defer="company.certificate_password"></x-input>
                                <x-datepicker label="{{ __('admin.certificate_expiration') }}" id="certificate_expiration" name="certificate_expiration" wire:model.defer="company.certificate_expiration" wire:key="certificate_expiration"
                                    class="flex datepicker" classElement="flex-grow lg:w-3/12 w-full lg:mr-2"></x-datepicker>
                            </div>
                            {{-- <div class="flex lg:flex-nowrap flex-wrap w-full">
                                <x-input label="{{ __('admin.fiscal_year') }}" skin="input_element" :edit="false" classElement="flex-grow lg:w-1/3 w-full lg:mr-2" value="{{ $company->fiscal_year }}"></x-input>
                                <x-select label="{{ __('admin.fiscal_start_month') }}" query="months" id="fiscal_start_month" name="fiscal_start_month" placeholder="{{ __('generic.choose') }}"
                                    :allow-clear="false" skin="single" :multiple="false" wire:model.defer="company.fiscal_start_month" wire:key='fiscal_start_month' class="flex-grow lg:w-2/6 w-full lg:mr-2"></x-select>
                                <x-select label="{{ __('admin.fiscal_end_month') }}" query="months" id="fiscal_end_month" name="fiscal_end_month" placeholder="{{ __('generic.choose') }}"
                                    :allow-clear="false" skin="single" :multiple="false" wire:model.defer="company.fiscal_end_month" wire:key='fiscal_end_month' class="flex-grow lg:w-2/6 w-full"></x-select>
                            </div> --}}
                            <div class="flex lg:flex-nowrap flex-wrap w-full">
                                <x-input label="{{ __('admin.email_invoice_template') }}" skin="tinymce" classElement="flex-grow lg:w-1/2 w-full lg:mr-2" data-height="250" wire:model.defer="company.email_invoice_template"></x-input>
                                <x-input label="{{ __('admin.email_budget_template') }}" skin="tinymce" classElement="flex-grow lg:w-1/2 w-full" data-height="250" wire:model.defer="company.email_budget_template"></x-input>
                            </div>
                            <div class="flex lg:flex-nowrap flex-wrap w-full">
                                <x-input label="{{ __('admin.email_proposal_template') }}" skin="tinymce" classElement="flex-grow lg:w-1/2 w-full lg:mr-2" data-height="250" wire:model.defer="company.email_proposal_template"></x-input>
                            </div>
                            <div class="flex flex-wrap w-full justify-end mt-2">
                                <x-button icon="save" wire:click="saveCompany()" :hideText="false">
                                    {{ __('generic.button_save') }}
                                </x-button>
                            </div>
                        </div>
                        <div x-show="active_tab == 'accounts'" id="accounts">
                            <livewire:admin.company-accounts :company_id="$company->id">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Upload logo modal --}}
    <x-modal x-data="{ open: false }" @uploadmodal.window="open=event.detail.open;" maxWidth="max-w-2xl" :btnCancel="true" :diposable="true">
        <x-slot name="title">
            {{ __('admin.upload_logo') }}
        </x-slot>
        <x-slot name="content">
            @if ($logo)
                <img class="my-4 mx-2" src="{{ $logo->temporaryUrl() }}" width="150">
            @endif
        </x-slot>
        <x-slot name="buttons">
            @if ($logo)
                <x-button @click="$wire.logoSave" :hideText="false" icon="save">
                    {{ __('generic.button_save') }}
                </x-button>
            @endif
        </x-slot>
    </x-modal>
    @section('js-scripts')
    <script>
        function togglePassword()
        {
            password = document.getElementById('certificate_password');
            if (password.type === "password") {
                password.type = "text";
            } else {
                password.type = "password";
            }
        }
    </script>
    <script src="/build/tinymce/tinymce.min.js"></script>
    @endsection
</x-app.document>
