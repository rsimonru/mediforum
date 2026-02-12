
<x-app.documents buttonsWidth="lg:w-2/3" breadcrumbsWidth="lg:w-1/3">
    @section('buttons')
        <x-search-form :placeholder="__('sales.customer_vat_number')" wire:model.debounce.500ms="search" />
        <x-select query="fiscal_years" id="filter_fiscal_year0" name="filter_fiscal_year0" placeholder="{{ __('generic.choose') }}" skin="inline"
                :allowClear="false" :multiple="false" wire:model="working_fiscal_year" wire:key.defer='filter_fiscal_year0' class="w-15"></x-select>

        @if(!auth()->user()->commission_on_invoices)
            <x-button-dropdown class="w-40" @buttondd.window="open=event.detail.open;">
                <li class="hover:bg-slate-200">
                    <a class="font-medium text-sm text-slate-600 hover:text-slate-800 flex py-1 px-3 items-center" href="#0" wire:click="generatePDF" @focus="open = true" @focusout="open = false">
                        {{-- <x-icons icon="pdf" class="la-lg mr-2"></x-icons> {{ __('generic.button_print') }} --}}
                        <div wire:loading.remove wire:target="generatePDF">
                            <x-icons icon="pdf" :noText="false" class='la-lg mr-2'></x-icons>
                            {{ __('generic.button_print') }}
                        </div>
                        <div wire:loading wire:target="generatePDF">
                            <i class="fas fa-circle-notch fa-spin mr-2"></i>
                        </div>
                    </a>
                </li>
                <li class="hover:bg-slate-200">
                    <a class="font-medium text-sm text-slate-600 hover:text-slate-800 flex py-1 px-3 items-center" href="#0" wire:click="sendInvoicesModal" @focus="open = true" @focusout="open = false">
                        <x-icons icon="send" class="la-lg mr-2"></x-icons> {{ __('generic.button_send') }}
                    </a>
                </li>
                <li class="hover:bg-slate-200">
                    <a class="font-medium text-sm text-slate-600 hover:text-slate-800 flex py-1 px-3 items-center w-40" href="#0" @click="$dispatch('paidmodal',{open:true}); open = false" @focus="open = true" @focusout="open = false">
                        <x-icons icon="euro" class="la-lg mr-2"></x-icons>{{ __('sales.mark_paid') }}
                    </a>
                </li>
                <li class="hover:bg-slate-200">
                    <a class="font-medium text-sm text-slate-600 hover:text-slate-800 flex py-1 px-3 items-center w-40" href="#0" @click="$dispatch('sentmodal',{open:true}); open = false" @focus="open = true" @focusout="open = false">
                        <x-icons icon="send" class="la-lg mr-2"></x-icons>{{ __('sales.mark_sent') }}
                    </a>
                </li>
                <li class="hover:bg-slate-200">
                    <a class="font-medium text-sm text-slate-600 hover:text-slate-800 flex py-1 px-3 items-center w-40" href="#0" @click="$dispatch('assigntomodal',{open:true}); open = false" @focus="open = true" @focusout="open = false">
                        <x-icons icon="accept" class="la-lg mr-2"></x-icons>{{ __('sales.assign_to') }}
                    </a>
                </li>
            </x-button-dropdown>
        @endif

        <x-button icon="filter" @click="$dispatch('filtermodal',{open:true})" :hideText="true">
            {{ __('generic.button_filter') }}
        </x-button>
        <x-button icon="excel" color="success" wire:click="excelExport" :hideText="true">
            Excel
        </x-button>
        @can("INVOICES_CREATE")
        <x-button icon="new" type="a" href="{{ emt_signedRoute('sales.invoice.new') }}" :hideText="true">
            {{ __('generic.button_new') }}
        </x-button>
        @endcan
    @endsection
    @section('breadcrumbs')
        <li class="flex">{{ __('sales.sales') }}</li>
        <li class="flex las la-braille"></li>
        <li class="flex">{{ trans_choice('sales.invoices', 2) }}</li>
    @endsection
    <div class="flex flex-col h-auto overflow-y-auto">
        <div class="flex w-full lg:h-10 lg:flex-nowrap flex-wrap">
            <div class="flex card lg:w-3/12 w-full lg:mr-2 mb-2 justify-center p-1">
                <span class="text-primary font-bold">{{ trans_choice('sales.invoices', 2) }}: {{ number_format($sumary->documents, 0, ',', '.') }}</span>
            </div>
            <div class="flex card lg:w-3/12 w-full lg:mr-2 mb-2 justify-center p-1">
                <span class="text-primary font-bold">{{ __('sales.base_amount') }}: {{ number_format($sumary->base_line, 2, ',', '.') }}€</span>
            </div>
            <div class="flex card lg:w-3/12 w-full lg:mr-2 mb-2 justify-center p-1">
                <span class="text-primary font-bold">{{ __('sales.total_invoiced') }}: {{ number_format($sumary->total_line, 2, ',', '.') }}€</span>
            </div>
            <div class="flex card lg:w-3/12 w-full mb-2 justify-center p-1">
                <span class="text-primary font-bold">{{ __('sales.total_charged') }}: {{ number_format($sumary->total_paid, 2, ',', '.') }}€</span>
            </div>
        </div>
        <div class="flex flex-col h-full overflow-y-auto">
            @if (length($invoices) > 0)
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
                            <th width="10%" wire:click="sortBy('number')">
                                @include('/layouts/sorting-icon',['vcField'=>[ __('sales.invoice_number'), 'number']])
                            </th>
                            {{-- <th wire:click="sortBy('invoice_date')">
                                @include('/layouts/sorting-icon',['vcField'=>[ __('sales.invoice_date'), 'invoice_date']])
                            </th> --}}
                            <th wire:click="sortBy('legal_form')">
                                @include('/layouts/sorting-icon',['vcField'=>[ trans_choice('sales.customers', 1), 'legal_form']])
                            </th>
                            <th width="25%">
                                {{ __('generic.concept') }}
                            </th>
                            <th width="10%">
                                {{ __('sales.base_amount') }}
                            </th>
                            {{-- <th width="10%">
                                {{ __('sales.taxes_amount') }}
                            </th> --}}
                            <th width="10%">
                                {{ __('sales.total_amount') }}
                            </th>
                            <th width="10%">
                                {{ __('generic.state') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class=" text text-sm divide-y divide-slate-200 border-b border-slate-200">
                        @foreach($invoices as $invoice)
                        <tr>
                            <td class="text-center">
                                <label class="custom-checkbox justify-center">
                                    <input type="checkbox" class="form-checkbox" wire:model.defer="selected.{{ $invoice->id }}" id="selected_{{ $invoice->id }}">
                                    <span></span>
                                </label>
                            </td>
                            <td class="text-center">
                                <a href="{{ emt_signedRoute('sales.invoices.id', ['id' => $invoice->id]) }}" class="text-primary">
                                    {{ $invoice->number }}
                                    <p class="text-xs">{{ ($invoice->invoice_date) ? $invoice->invoice_date->format('d-m-Y'):'' }}</p>
                                </a>
                            </td>
                            {{-- <td class="text-center">{{ ($invoice->invoice_date) ? $invoice->invoice_date->format('d-m-Y'):'' }}</td> --}}
                            <td class="">{{ $invoice->legal_form }}</td>
                            <td class=""><span>{{ html_entity_decode(strip_tags($invoice->sales_invoices_products->first()->description)) }}</span></td>
                            <td class="text-center {{ ($invoice->base_line < 0 ? 'text-red': '' ) }}">{{ number_format($invoice->base_line, 2, ',', '.') }}€</td>
                            {{-- <td class="text-center">{{ number_format($invoice->tax_line, 2, ',', '.') }}€</td> --}}
                            <td class="text-center {{ ($invoice->total_line < 0 ? 'text-red': '' ) }}">{{ number_format($invoice->total_line, 2, ',', '.') }}€</td>
                            <td class="text-center flex flex-nowrap">
                                <div class="w-4/6">
                                    @if($invoice->verifactu_data)
                                        <p class="text-xs">VF</p>
                                    @endif
                                    <a href="{{ emt_signedRoute('general.pdf-download', ['model' => 'SalesInvoice', 'id' => $invoice->id]) }}" target="_blank" class="badge badge_{{ $invoice->state->class }} uppercase text-xs">
                                        {{ $invoice->state->description }}
                                    </a>
                                    @if($invoice->state_id == config('constants.states.paid'))
                                        <p class="text-xs">{{ ($invoice->paid_date) ? $invoice->paid_date->format('d-m-Y'):'' }}</p>
                                    @endif
                                </div>
                                <div class="w-2/6">
                                    @if(!empty($invoice->sent_date))
                                    <x-tooltip class="las la-lg la-envelope">{{ __('generic.send_date') . ': '. $invoice->sent_date->format('d-m-Y') }}</x-tooltip>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </x-table>
                <x-slot:pagination>
                    {{ $invoices->links('pagination::tailwind') }}
                </x-slot>
            @else
                <div class="h-full">
                    <div class="alert bg-primary-300 text-white mt-3 text-center">
                        {{ __('sales.no_invoices') }}
                    </div>
                </div>
            @endif

        </div>
    </div>
    <div>
        {{-- Filter modal --}}
        <x-modal x-data="{ open: false }" @filtermodal.window="open=event.detail.open;" maxWidth="max-w-2xl" :btnCancel="false">
            <x-slot name="title">
                {{ __('generic.filter') }}
            </x-slot>
            <x-slot name="content">
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-select label="{{ trans_choice('generic.states', 1) }}" query="states" :parameters="['parameter1' => App\Models\SalesInvoice::class]" id="filter_states" name="filter_states" placeholder="{{ __('generic.choose') }}"
                        :allowClear="true" :multiple="true" wire:model.defer="filter_states" wire:key.defer='filter_states' class="lg:w-1/2 w-full lg:mr-2"></x-select>
                    <x-select label="{{ __('sales.assigned_to') }}" query="users" :parameters="['parameter2' => 1]" id="filter_assigned_to" name="filter_assigned_to" placeholder="{{ __('generic.choose') }}"
                        :allowClear="true" :multiple="true" wire:model.defer="filter_assigned_to" wire:key.defer='filter_assigned_to' class="lg:w-1/2 w-full"></x-select>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-select label="{{ __('generic.date') }}" query="dates_invoices" id="filter_date_date" name="filter_date_date" placeholder="{{ __('generic.choose') }}"
                        :allowClear="true" wire:model.defer="filter_date.0" wire:key='filter_date_date' class="flex-grow lg:w-1/3 w-full lg:mr-2"></x-select>
                    <x-datepicker label="{{ __('generic.from') }}" id="filter_date_from" name="filter_date_from" wire:model.defer="filter_date.1" wire:key="filter_date_from" class="datepicker" classElement="flex-grow lg:w-1/3 w-full lg:mr-2"></x-datepicker>
                    <x-datepicker label="{{ __('generic.to') }}" id="filter_date_to" name="filter_date_to" wire:model.defer="filter_date.2" wire:key="filter_date_to" class="datepicker" classElement="flex-grow lg:w-1/3 w-full"></x-datepicker>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-select label="{{ trans_choice('sales.customers', 1) }}" query="thirdparties" :parameters="['parameter1'=> 1 ]" id="filter_thirdparties" name="filter_thirdparties" placeholder="{{ __('generic.choose') }}"
                        :allowClear="true" :multiple="true" wire:model.defer="filter_thirdparties" wire:key='filter_thirdparties' class="flex-grow lg:w-1/2 w-full"></x-select>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-input label="{{ __('generic.amount') }} {{ __('generic.from') }}" skin="input_numeric" :edit="true" class="text-right" classElement="flex-grow lg:w-1/2 w-full lg:mr-2" wire:model.defer="filter_amount.0" addOn="las la-lg la-euro-sign"></x-input>
                    <x-input label="{{ __('generic.amount') }} {{ __('generic.to') }}" skin="input_numeric" :edit="true" class="text-right" classElement="flex-grow lg:w-1/2 w-full" wire:model.defer="filter_amount.1" addOn="las la-lg la-euro-sign"></x-input>
                </div>
            </x-slot>
            <x-slot name="buttons">
                <x-button wire:click="deleteFilter" icon="delete" :hideText="false">
                    {{ ucfirst(__('generic.button_delete')) }}
                </x-button>
                <x-button wire:click="filterInvoices" icon="filter" :hideText="false">
                    {{ ucfirst(__('generic.button_filter')) }}
                </x-button>
            </x-slot>
        </x-modal>
        {{-- Send modal --}}
        <x-modal x-data="{ open: false }" @sendmodal.window="open=event.detail.open;" maxWidth="max-w-2xl" :btnCancel="true" :diposable="true">
            <x-slot name="title">
                {{ trans_choice('sales.send_invoices', 2) }}
            </x-slot>
            <x-slot name="content">
                <div class="flex flex-wrap w-full">
                    <h5 class="mb-2">Se han seleccionado {{ length($selected) }} facturas</h5>
                    @if(length($empty_email_invoices) > 0)
                        <h2 class="flex w-full">Facturas sin email</h2>
                        @foreach($empty_email_invoices as $invoice)
                            <span class="flex w-full">{{ $invoice->number}} - {{ $invoice->thirdparty->legal_form }}</span>
                        @endforeach
                    @endif
                    @if(length($email_invoices) > 0)
                        <h2 class="flex w-full text-black">Facturas a enviar</h2>
                        <ul>
                            @foreach($email_invoices as $invoice)
                                <li class="flex w-full ml-4">{{ $invoice->number}} - {{ $invoice->email}}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full mt-2">
                    <x-checkbox classElement="flex w-2/6 flex-grow mr-2" label="{{ __('sales.send_copy') }}" type="switch" value="1" wire:model.defer="send_copy"></x-checkbox>
                    <x-input label="e-mail" skin="input_element" :edit="true" classElement="flex-grow w-4/6 w-full" wire:model.defer="email_bcc" ></x-input>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-input label="{{ __('sales.email_text') }}" skin="tinymce" classElement="flex-grow w-full" data-height="250" wire:model.defer="email_text"></x-input>
                </div>
            </x-slot>
            <x-slot name="buttons">
                <x-button wire:click="sendInvoices" icon="send" :hideText="false">
                    {{ ucfirst(__('generic.button_send')) }}
                </x-button>
            </x-slot>
        </x-modal>
        {{-- Paid modal --}}
        <x-modal x-data="{ open: false }" @paidmodal.window="open=event.detail.open;" maxWidth="max-w-xl" :btnCancel="true">
            <x-slot name="title">
                {{ __('sales.mark_paid') }}
            </x-slot>
            <x-slot name="content">
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-datepicker label="{{ __('generic.date') }}" id="paid_date" name="paid_date" wire:model.defer="paid_date" wire:key="paid_date" class="datepicker" classElement="flex-grow w-full"></x-datepicker>
                </div>
            </x-slot>
            <x-slot name="buttons">
                <x-button wire:click="markPaidInvoices" icon="euro" :hideText="false">
                    {{ ucfirst(__('sales.mark_paid')) }}
                </x-button>
            </x-slot>
        </x-modal>
        {{-- Mark sent modal --}}
        <x-modal x-data="{ open: false }" @sentmodal.window="open=event.detail.open;" maxWidth="max-w-xl" :btnCancel="true">
            <x-slot name="title">
                {{ __('sales.mark_sent') }}
            </x-slot>
            <x-slot name="content">
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-datepicker label="{{ __('generic.date') }}" id="sent_date" name="sent_date" wire:model.defer="sent_date" wire:key="sent_date" class="datepicker" classElement="flex-grow w-full"></x-datepicker>
                </div>
            </x-slot>
            <x-slot name="buttons">
                <x-button wire:click="markSentInvoices" icon="send" :hideText="false">
                    {{ ucfirst(__('sales.mark_sent')) }}
                </x-button>
            </x-slot>
        </x-modal>
        {{-- Assign to modal --}}
        <x-modal x-data="{ open: false }" @assigntomodal.window="open=event.detail.open;" maxWidth="max-w-xl" :btnCancel="true">
            <x-slot name="title">
                {{ __('sales.assign_to') }}
            </x-slot>
            <x-slot name="content">
                <x-select label="{{ trans_choice('generic.users', 1) }}" query="users" :parameters="['parameter2' => 1]" id="assigned_to" name="assigned_to" placeholder="{{ __('generic.choose') }}"
                    :allowClear="true" :multiple="false" wire:model.defer="assigned_to" wire:key='assigned_to' class="w-full"></x-select>
            </x-slot>
            <x-slot name="buttons">
                <x-button wire:click="assignToInvoices" icon="accept" :hideText="false">
                    {{ ucfirst(__('sales.assign')) }}
                </x-button>
            </x-slot>
        </x-modal>
    </div>
    @section('js-scripts')
    <script src="/build/tinymce/tinymce.min.js"></script>
    @endsection
</x-app.documents>

