<x-app.document buttonsWidth="lg:w-2/3" breadcrumbsWidth="lg:w-1/3">
    @section('buttons')
        @if($project->id)
            @if (length($project->sales_invoices_products)==0)
                @can("SERVICES_DELETE")
                    <x-button icon="delete" color="danger" @click="$dispatch('deletemodal', {open:true})" :hideText="false">
                        {{ __('generic.button_delete') }}
                    </x-button>
                @endcan
            @endif
        @endif
        @can("SERVICES_UPDATE")
            <x-button icon="save" wire:click="saveProject" :hideText="false">
                {{ __('generic.button_save') }}
            </x-button>
        @endcan
    @endsection
    @section('breadcrumbs')
    <li class="flex">{{ __('sales.sales') }}</li>
        <li class="flex las la-braille"></li>
        <li class="flex"><x-button :hideText="false" type="breadcrumb" href="{{ emt_signedRoute('sales.services') }}">{{ trans_choice('sales.services', 2) }}</x-button></li>
        <li class="flex las la-braille"></li>
        <li class="flex">{{ ($project->id) ? $project->id : __('generic.new') }}</li>
    @endsection

    <div class="flex w-full flex-wrap overflow-y-auto">
        <div class="flex lg:flex-nowrap flex-wrap w-full">
            <div class="flex flex-wrap lg:w-1/2 w-full mr-2">
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-input label="{{ __('generic.description') }}" skin="input_element" :edit="true" classElement="flex-grow lg:w-8/12 w-full" wire:model.defer="project.name"></x-input>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-input label="{{ __('sales.reference') }}" skin="input_element" :edit="true" classElement="flex-grow lg:w-6/12 w-full lg:mr-2" wire:model.defer="project.reference"></x-input>
                    <x-checkbox label="{{ __('sales.reference_required') }}" type="switch" class="w-full" classElement="lg:w-3/12 flex-grow lg:mr-2" value="1" wire:model.defer="project.reference_required"></x-checkbox>
                    <x-select label="{{ trans_choice('generic.years', 1) }}" query="fiscal_years" id="fiscal_year" name="fiscal_year" placeholder="{{ __('generic.choose') }}"
                        :allowClear="false" :multiple="false" wire:model.defer="project.fiscal_year" wire:key='fiscal_year' class="lg:w-3/12 w-full"></x-select>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-select label="{{ __('sales.bank_account') }}" query="banks_accounts" :parameters="['parameter1'=> session('company')->id ]" id="bank_account_id" name="bank_account_id" placeholder="{{ __('generic.choose') }}"
                        :allowClear="true" :multiple="false" wire:model.defer="project.bank_account_id" wire:key='bank_account_id' class="flex-grow lg:w-1/2 w-full"></x-select>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-textarea label="{{ __('generic.observations') }}" skin="textarea-element" rows="3" classElement="flex-grow lg:w-1/2 w-full" wire:model.defer="project.description"></x-input>
                </div>
            </div>
            <div class="flex flex-wrap lg:w-1/2 w-full content-start">
                <div class="flex lg:flex-nowrap flex-wrap w-full h-min">
                    <x-select label="{{ trans_choice('sales.customers', 1) }}" query="thirdparties" :parameters="['parameter1'=> 1 ]" id="thirdparty_id" name="thirdparty_id" placeholder="{{ __('generic.choose') }}"
                        :allowClear="false" :multiple="false" wire:model="thirdparty_id" wire:key='thirdparty_id' class="flex-grow lg:w-4/12 w-full"></x-select>
                </div>
                <div class="flex flex-wrap w-full pl-2 h-min">
                    <div class="flex lg:flex-nowrap flex-wrap w-full">
                        <span class="flex mr-2 font-bold">{{ __('generic.vat') }}:</span> <span class="">{{ $thirdparty->vat }}</span>
                    </div>
                    <div class="flex lg:flex-nowrap flex-wrap w-full">
                        <span class="flex mr-2 font-bold">{{ __('generic.address') }}:</span> <span class="">{{ $thirdparty->address }}</span>
                    </div>
                    <div class="flex lg:flex-nowrap flex-wrap w-full">
                        @if($thirdparty_id)
                        <span class="flex w-full">{{ $thirdparty->town }}, {{ $thirdparty->zip }} - {{ $thirdparty->province }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="flex flex-wrap w-full">
            <div class="grid grid-cols-8 gap-2">
                @for($i = 1; $i<=12; $i++)
                <x-input label="{{ config('constants.months.'.$i) }}" skin="input_numeric" :edit="true" class="text-right" classElement="flex-grow w-full"
                    wire:model.defer="project.month_values.{{ $i-1 }}.amount" addOn="las la-lg la-euro-sign"></x-input>
                <x-input label="Ref. {{ config('constants.months.'.$i) }}" skin="input_element" :edit="true" class="" classElement="flex-grow w-full"
                    wire:model.defer="project.month_values.{{ $i-1 }}.ref"></x-input>
                @endfor
            </div>
        </div>
    </div>
    {{-- Delete budget Modal --}}
    <x-modal x-data="{ open: false }" @deletemodal.window="open=event.detail.open;" maxWidth="max-w-lg" :btnCancel="true" :diposable="false">
        <x-slot name="title">
            {{ __('sales.delete_service') }}
        </x-slot>
        <x-slot name="content">
            {{ __('generic.sure') }}
        </x-slot>
        <x-slot name="buttons">
            <x-button @click="$wire.confirmDelete(true)" :hideText="false" icon="accept">
                {{ __('generic.button_accept') }}
            </x-button>
        </x-slot>
    </x-modal>
</x-app.document>
