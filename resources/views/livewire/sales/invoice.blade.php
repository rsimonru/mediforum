<x-app.document buttonsWidth="lg:w-2/3" breadcrumbsWidth="lg:w-1/3">
    @section('buttons')
        @if($invoice->id)
            @if($invoice->verifactu_data)
                <x-button icon="extract" @click="$dispatch('verifactumodal', {open:true})" :hideText="true">
                    VeriFactu
                </x-button>
            @endif
            @if(empty($invoice->verifactu_data) && empty($invoice->paid_date) && empty($invoice->sent_date) && $invoice->state_id == config('constants.states.pending'))
                @can("INVOICES_DELETE")
                    <x-button icon="delete" color="danger" @click="$dispatch('deletemodal', {open:true})" :hideText="true">
                        {{ __('generic.button_delete') }}
                    </x-button>
                @endcan
            @endif
            <x-button icon="pdf" wire:click="generatePDF" :hideText="true">
                {{ __('generic.button_print') }}
            </x-button>
            <x-button icon="send" @click="$dispatch('sendmodal', {open:true})" :hideText="true">
                {{ __('generic.button_send') }}
            </x-button>
        @endif
        @can("INVOICES_UPDATE")
            <x-button icon="save" wire:click="saveInvoice" :hideText="true">
                {{ __('generic.button_save') }}
            </x-button>
        @endcan
    @endsection
    @section('breadcrumbs')
    <li class="flex">{{ __('sales.sales') }}</li>
        <li class="flex las la-braille"></li>
        <li class="flex"><x-button :hideText="false" type="breadcrumb" href="{{ emt_signedRoute('sales.invoices') }}">{{ trans_choice('sales.invoices', 2) }}</x-button></li>
        <li class="flex las la-braille"></li>
        <li class="flex">{{ ($invoice->id) ? $invoice->number : __('generic.new') }}</li>
    @endsection

    <div class="flex w-full lg:flex-nowrap flex-wrap overflow-y-auto">
        <div class="flex flex-wrap lg:w-1/2 w-full mr-2">
            <div class="flex lg:flex-nowrap flex-wrap w-full">
                <x-input label="{{ __('sales.invoice_number') }}" skin="input_element" :edit="false" classElement="flex-grow lg:w-3/12 w-full lg:mr-2" value="{{ $invoice->number }}"></x-input>
                <x-select label="{{ trans_choice('generic.years', 1) }}" query="fiscal_years" id="fiscal_year" name="fiscal_year" placeholder="{{ __('generic.choose') }}"
                    :allowClear="false" :multiple="false" wire:model.defer="invoice.fiscal_year" wire:key='fiscal_year' class="lg:w-3/12 w-full lg:mr-2"></x-select>
                <x-input label="{{ __('sales.reference') }}" skin="input_element" :edit="true" classElement="flex-grow lg:w-6/12 w-full" wire:model.defer="invoice.reference"></x-input>
            </div>
            <div class="flex lg:flex-nowrap flex-wrap w-full">
                <x-select label="{{ trans_choice('generic.states', 1) }}" query="states" :parameters="['parameter1' => App\Models\SalesInvoice::class]" id="state_id" name="state_id" placeholder="{{ __('generic.choose') }}"
                    :allowClear="false" :multiple="false" wire:model.defer="invoice.state_id" wire:key='state_id' class="lg:w-1/2 w-full lg:mr-2"></x-select>
                <x-select label="{{ __('sales.assigned_to') }}" query="users" :parameters="['parameter2' => 1]" id="assigned_to" name="assigned_to" placeholder="{{ __('generic.choose') }}"
                    :allowClear="true" :multiple="false" wire:model.defer="invoice.assigned_to" wire:key='assigned_to' class="lg:w-1/2 w-full"></x-select>
            </div>
            <div class="flex lg:flex-nowrap flex-wrap w-full">
                <x-datepicker label="{{ __('sales.invoice_date') }}" id="invoice_date" name="invoice_date" wire:model.defer="invoice.invoice_date" wire:key="invoice_date"
                    class="flex datepicker" classElement="flex-grow lg:w-3/12 w-full lg:mr-2"></x-datepicker>
                <x-datepicker label="{{ __('generic.payment_date') }}" id="paid_date" name="paid_date" wire:model.defer="invoice.paid_date" wire:key="paid_date"
                    class="datepicker" classElement="flex-grow lg:w-4/12 w-full lg:mr-2"></x-datepicker>
                <x-datepicker label="{{ __('generic.send_date') }}" id="sent_date" name="sent_date" wire:model.defer="invoice.sent_date" wire:key="sent_date"
                    class="datepicker" classElement="flex-grow lg:w-4/12 w-full"></x-datepicker>
            </div>
            <div class="flex lg:flex-nowrap flex-wrap w-full">
                <x-select label="{{ trans_choice('sales.services', 1) }}" query="projects" :parameters="['parameter1'=> $thirdparty_id, 'parameter2'=> $invoice->fiscal_year ]"
                    id="project_id" name="project_id" placeholder="{{ __('generic.choose') }}"
                    :allowClear="false" :multiple="false" wire:model="line.project_id" wire:key='project_id' class="flex-grow lg:w-4/6 w-full lg:mr-2"></x-select>
                <x-select label="{{ trans_choice('sales.months', 1) }}" query="months" id="month" name="month" placeholder="{{ __('generic.choose') }}"
                    :allowClear="false" :multiple="false" wire:model="line.month" wire:key='month' class="flex-grow lg:w-2/6 w-full"></x-select>
            </div>
            <div class="flex lg:flex-nowrap flex-wrap w-full">
                <x-select label="{{ __('sales.bank_account') }}" query="banks_accounts" :parameters="['parameter1'=> session('company')->id ]" id="bank_account_id" name="bank_account_id" placeholder="{{ __('generic.choose') }}"
                    :allowClear="false" :multiple="false" wire:model.defer="invoice.bank_account_id" wire:key='bank_account_id' class="flex-grow lg:w-1/2 w-full lg:mr-2"></x-select>
                <x-input label="{{ __('generic.email') }}" skin="input_element" :edit="true" classElement="flex-grow lg:w-1/2 w-full" wire:model.defer="invoice.email"></x-input>
            </div>
            <div class="flex lg:flex-nowrap flex-wrap w-full">
                <x-input label="{{ __('generic.amount') }}" skin="input_numeric" :edit="true" class="text-right" classElement="flex-grow lg:w-4/12 w-full lg:mr-2" wire:model="line.base_unit" addOn="las la-lg la-euro-sign"></x-input>
                <x-select label="{{ __('sales.tax_type') }}" query="tax_types_values" id="tax_type" name="tax_type" placeholder="{{ __('generic.choose') }}"
                    :allowClear="false" :multiple="false" wire:model="line.tax_type" wire:key='tax_type' class="flex-grow lg:w-4/12 w-full lg:mr-2"></x-select>
                <x-input label="{{ __('sales.tax_line') }}" skin="input_element" :edit="false" classElement="flex-grow lg:w-4/12 w-full text-right lg:mr-2" value="{{ number_format($line->tax_line,'2',',','.') }}€"></x-input>
                <x-input label="{{ __('sales.total_amount') }}" skin="input_element" :edit="false" classElement="flex-grow lg:w-4/12 w-full text-right" value="{{ number_format($line->total_line,'2',',','.') }}€"></x-input>
            </div>
            <div class="flex lg:flex-nowrap flex-wrap w-full">
                <x-textarea label="{{ __('generic.observations') }}" skin="textarea-element" rows="3" classElement="flex-grow lg:w-1/2 w-full" wire:model.defer="invoice.observations"></x-input>
            </div>
            <div class="flex lg:flex-nowrap flex-wrap w-full">
                <x-textarea label="{{ __('generic.internal_note') }}" skin="textarea-element" rows="3" classElement="flex-grow lg:w-1/2 w-full" wire:model.defer="invoice.internal_note"></x-input>
            </div>
        </div>
        <div class="flex flex-wrap lg:w-1/2 w-full">
            {{-- <div class="flex lg:flex-nowrap flex-wrap w-full"> --}}
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-select label="{{ trans_choice('sales.customers', 1) }}" query="thirdparties" :parameters="['parameter1'=> 1 ]" id="thirdparty_id" name="thirdparty_id" placeholder="{{ __('generic.choose') }}"
                        :allowClear="false" :multiple="false" wire:model="thirdparty_id" wire:key='thirdparty_id' class="flex-grow lg:w-4/12 w-full"></x-select>
                </div>
                <div class="flex flex-wrap w-full pl-2">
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
                    <div class="flex lg:flex-nowrap flex-wrap w-full">
                        <span class="flex mr-2 font-bold">{{ __('generic.email') }}:</span> <span class="">{{ $thirdparty->email }}</span>
                    </div>
                    <div class="flex lg:flex-nowrap flex-wrap w-full">
                        <span class="flex mr-2 font-bold">{{ __('generic.invoice_email') }}:</span> <span class=" ">{{ $thirdparty->invoice_email }}</span>
                    </div>
                </div>
            {{-- </div> --}}

            <div class="flex lg:flex-nowrap flex-wrap w-full">
                <x-input label="{{ __('generic.concept') }}" skin="tinymce" classElement="flex-grow w-full" data-height="350" wire:model.defer="line.description"></x-input>
            </div>
        </div>
    </div>

    {{-- Delete invoice Modal --}}
    <x-modal x-data="{ open: false }" @deletemodal.window="open=event.detail.open;" maxWidth="max-w-lg" :btnCancel="true" :diposable="true">
        <x-slot name="title">
            {{ __('sales.delete_invoice') }}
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
    {{-- Send invoice Modal --}}
    <x-modal x-data="{ open: false }" @sendmodal.window="open=event.detail.open;" maxWidth="max-w-xl" :btnCancel="true" :diposable="true">
        <x-slot name="title">
            {{ trans_choice('sales.send_invoices', 1) }}
        </x-slot>
        <x-slot name="content">
            <div class="flex lg:flex-nowrap flex-wrap w-full">
                <x-input label="{{ __('generic.email') }}" skin="input_element" :edit="true" classElement="flex-grow lg:w-4/12 w-full" wire:model.defer="email" ></x-input>
            </div>
            <div class="flex lg:flex-nowrap flex-wrap w-full">
                <x-checkbox classElement="flex w-2/6 flex-grow mr-2" label="{{ __('sales.send_copy') }}" type="switch" value="1" wire:model.defer="send_copy"></x-checkbox>
                <x-input label="e-mail" skin="input_element" :edit="true" classElement="flex-grow w-4/6 w-full" wire:model.defer="email_bcc" ></x-input>
            </div>
            <div class="flex lg:flex-nowrap flex-wrap w-full">
                <x-input label="{{ __('sales.email_text') }}" skin="tinymce" classElement="flex-grow w-full" data-height="250" wire:model.defer="email_text"></x-input>
            </div>
        </x-slot>
        <x-slot name="buttons">
            <x-button wire:click="sendPDF" :hideText="false" icon="send">
                {{ __('generic.button_send') }}
            </x-button>
        </x-slot>
    </x-modal>
    {{-- Verifactu Modal --}}
    <x-modal x-data="{ open: false }" @verifactumodal.window="open=event.detail.open;" maxWidth="max-w-xl" :btnCancel="false" :diposable="true">
        <x-slot name="title">
            VeriFactu
        </x-slot>
        <x-slot name="content">
            <div class="flex lg:flex-nowrap flex-wrap w-full overflow-auto h-96">
                <andypf-json-viewer
                    expanded="true"
                    show-size="false"
                    show-data-types="false"
                >
                    {{ json_encode($invoice->verifactu_data['result'] ?? []) }}
                </andypf-json-viewer>
            </div>
        </x-slot>
        <x-slot name="buttons">
        </x-slot>
    </x-modal>
    @section('js-scripts')
    <script src="/build/tinymce/tinymce.min.js"></script>
    @endsection
</x-app.document>
