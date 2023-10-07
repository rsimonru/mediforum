
<x-app.documents buttonsWidth="lg:w-2/3" breadcrumbsWidth="lg:w-1/3">
    @section('buttons')
        <x-search-form :placeholder="__('sales.name_customer')" wire:model.debounce.500ms="search" />
        <x-select query="fiscal_years" id="filter_fiscal_year0" name="filter_fiscal_year0" placeholder="{{ __('generic.choose') }}" skin="inline"
                :allowClear="false" :multiple="false" wire:model="working_fiscal_year" wire:key.defer='filter_fiscal_year0' class="w-15"></x-select>

        <x-button icon="filter" @click="$dispatch('filtermodal',{open:true})" :hideText="true">
            {{ __('generic.button_filter') }}
        </x-button>
        <x-button icon="objective" @click="$dispatch('objectivesmodal',{open:true})" :hideText="true">
            {{ __('generic.button_objectives') }}
        </x-button>
        {{-- <x-button icon="excel" color="success" wire:click="excelExport" :hideText="true">
            Excel
        </x-button> --}}
        {{-- @can("INVOICES_CREATE") --}}
        <x-button icon="new" type="a" href="{{ emt_signedRoute('sales.service.new') }}" :hideText="true">
            {{ __('generic.button_new') }}
        </x-button>
        {{-- @endcan --}}
    @endsection
    @section('breadcrumbs')
        <li class="flex">{{ __('sales.sales') }}</li>
        <li class="flex las la-braille"></li>
        <li class="flex">{{ __('sales.billing_state') }}</li>
    @endsection
    <div class="flex flex-col h-auto overflow-y-auto">
        <div class="flex w-full lg:h-10 lg:flex-nowrap flex-wrap">
            <div class="flex card lg:w-6/12 w-full lg:mr-2 mb-2 justify-center p-1">
                <span class="text-primary font-bold">{{ trans_choice('sales.services', 2) }}: {{ number_format(length($services), 0, ',', '.') }}</span>
            </div>
            <div class="flex card lg:w-6/12 w-full lg:mr-2 mb-2 justify-center p-1">
                <span class="text-primary font-bold">{{ __('sales.total_invoiced') }}: {{ number_format($grand_total_invoiced, 2, ',', '.') }}€</span>
            </div>
        </div>
        <div class="flex flex-col h-full overflow-y-auto">
            @if (length($services) > 0)
                <x-table class="table_bordered">
                    <thead class="text-xs table-header-group font-semibold uppercase text-slate-500 border-t border-b border-slate-200">
                        <tr>
                            <th width="12%" wire:click="sortBy('t.legal_form')">
                                @include('/layouts/sorting-icon',['vcField'=>[ trans_choice('sales.customers', 1), 't.legal_form']])
                            </th>
                            <th width="12%" wire:click="sortBy('name')">
                                @include('/layouts/sorting-icon',['vcField'=>[ __('generic.name'), 'name']])
                            </th>
                            <th width="8%">
                                <span class="block w-full text-center">{{ __('sales.order') }}</span>
                                <span class="flex w-full"><i class="ml-auto">A:</i></span>
                                <span class="flex w-full"><i class="ml-auto">P:</i></span>
                                <span class="flex w-full"><i class="ml-auto">F:</i></span>
                                <span class="flex w-full"><i class="ml-auto">NF:</i></span>
                            </th>
                            @php
                                $total_line = 0;
                            @endphp
                            @for($i = 1; $i<=12; $i++)
                                <th>
                                    @php
                                        $total_line += $total_months[$i];
                                    @endphp
                                    <span class="block w-full">{{ config('constants.months.'.$i) }}</span>
                                    <span class="block w-full text-black text-center">{{ number_format($total_line,0,',','.') }}</span>
                                    <span class="block w-full text-black">{{ number_format($total_months[$i],0,',','.') }}</span>
                                    <span class="block w-full cursor-pointer" @click="$wire.billingModal('B',{{ $i }})">{{ number_format($total_invoiced[$i],0,',','.') }}</span>
                                    <span class="block w-full cursor-pointer" @click="$wire.billingModal('P',{{ $i }})">{{ number_format($total_months[$i] - $total_invoiced[$i],0,',','.') }}</span>
                                </th>
                            @endfor
                            <th>
                                {{ __('sales.total_amount') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class=" text-xs divide-y divide-slate-200 border-b border-slate-200">

                        @foreach($services as $service)
                            @php
                                $total_line = 0;
                            @endphp
                        <tr>
                            <td class="">{{ $service->thirdparty->legal_form }}</td>
                            <td class="">
                                <a href="{{ emt_signedRoute('sales.services.id', ['id' => $service->id]) }}" class="text-primary">
                                    {{ $service->name }}
                                </a>
                            </td>
                            <td class=""><span class="block text-ellipsis overflow-hidden w-24">{{ $service->reference }}</span></td>
                            @for($i = 1; $i<=12; $i++)
                                @php
                                    $total_line += (is_numeric($service->month_values[$i]['amount'])) ? $service->month_values[$i]['amount'] : 0;
                                @endphp
                                <td class="text-center">
                                    {{ is_numeric($service->month_values[$i]['amount']) ? number_format($service->month_values[$i]['amount'],0,',','.') : 'ERR' }}
                                </td>
                            @endfor
                            <td class="text-right">
                                {{ number_format($total_line,2,',','.') }}
                            </td>
                        </tr>
                        {{-- @dd($service->sales_invoices_products) --}}
                        @endforeach
                    </tbody>
                </x-table>
            @else
                <div class="h-full">
                    <div class="alert bg-primary-300 text-white mt-3 text-center">
                        {{ __('sales.no_services') }}
                    </div>
                </div>
            @endif

        </div>
    </div>

    {{-- Filter modal --}}
    <x-modal x-data="{ open: false }" @filtermodal.window="open=event.detail.open;" maxWidth="max-w-2xl" :btnCancel="false">
        <x-slot name="title">
            {{ __('generic.filter') }}
        </x-slot>
        <x-slot name="content">
            <div class="flex lg:flex-nowrap flex-wrap w-full">
                <x-select label="{{ __('generic.date') }}" query="dates_projects" id="filter_date_date" name="filter_date_date" placeholder="{{ __('generic.choose') }}"
                    :allowClear="true" wire:model.defer="filter_date.0" wire:key='filter_date_date' class="lg:w-1/2 w-full lg:mr-2"></x-select>
                <x-datepicker label="{{ __('generic.from') }}" id="filter_date_from" name="filter_date_from" wire:model.defer="filter_date.1" wire:key="filter_date_from" class="datepicker" classElement="flex-grow lg:w-1/2 w-full lg:mr-2"></x-datepicker>
                <x-datepicker label="{{ __('generic.to') }}" id="filter_date_to" name="filter_date_to" wire:model.defer="filter_date.2" wire:key="filter_date_to" class="datepicker" classElement="flex-grow lg:w-1/2 w-full"></x-datepicker>
            </div>
            <div>
                <x-select label="{{ trans_choice('sales.customers', 1) }}" query="thirdparties" :parameters="['parameter1'=> 1 ]" id="filter_thirdparties" name="filter_thirdparties" placeholder="{{ __('generic.choose') }}"
                    :allowClear="true" :multiple="true" wire:model.defer="filter_thirdparties" wire:key='filter_thirdparties' class="flex-grow lg:w-1/2 w-full"></x-select>
            </div>
        </x-slot>
        <x-slot name="buttons">
            <x-button @click="$wire.deleteFilter" icon="delete" :hideText="false">
                {{ ucfirst(__('generic.button_delete')) }}
            </x-button>
            <x-button @click="$wire.filterProjects" icon="filter" :hideText="false">
                {{ ucfirst(__('generic.button_filter')) }}
            </x-button>
        </x-slot>
    </x-modal>
    {{-- Billing modal --}}
    <x-modal x-data="{ open: false }" @billingmodal.window="open=event.detail.open;" maxWidth="max-w-6xl" :btnCancel="true">
        <x-slot name="title">
            @if($state == 'P')
                {{ __('sales.billing') }}
            @else
                {{ __('sales.billing_state') }}
            @endif
        </x-slot>
        <x-slot name="content">

            @if (length($services) > 0)
            <div class="max-h-96 overflow-y-auto">
                <x-table class="table_bordered">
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
                            <th width="25%">
                                {{ trans_choice('sales.customers', 1) }}
                            </th>
                            <th width="25%">
                                {{ __('generic.name') }}
                            </th>
                            @if($state == 'P')
                            <th width="25%">
                                {{ __('sales.reference') }}
                            </th>
                            @endif
                            <th>
                                <span class="block w-full">{{ config('constants.months.'.$month) }}</span>
                                <span class="block w-full text-black">P: {{ number_format($total_months[$month],0,',','.') }}</span>
                                <span class="block w-full text-black">F: {{ number_format($total_invoiced[$month],0,',','.') }}</span>
                                <span class="block w-full text-black">NF: {{ number_format($total_months[$month] - $total_invoiced[$month],0,',','.') }}</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class=" text-xs divide-y divide-slate-200 border-b border-slate-200">
                        @foreach($services as $service)
                            @php
                                $products = $service->sales_invoices_products->where('month', $month);
                            @endphp
                            @if(($state == 'B' && length($products) > 0) || ($state == 'P' && $service->month_values[$month]['amount']!=0 && length($products) == 0))
                            <tr>
                                <td class="text-center">
                                    {{-- @if (($service->reference_required && !empty($references[$service->id])) || !$service->reference_required) --}}
                                        <label class="custom-checkbox justify-center">
                                            <input type="checkbox" class="form-checkbox" wire:model.defer="selected.{{ $service->id }}" id="selected_{{ $service->id }}">
                                            <span></span>
                                        </label>
                                    {{-- @endif --}}
                                </td>
                                <td class="">{{ $service->thirdparty->legal_form }}</td>
                                <td class="">{{ $service->name }}</td>
                                @if($state == 'P')
                                <td class="text-center">
                                    <div class="flex flex-nowrap">
                                        <x-input skin="input" fontClass="text-sm" :edit="true" classElement="lg:w-10/12 w-full" wire:model.defer="references.{{ $service->id }}"></x-input>
                                        @if ($service->reference_required && empty($references[$service->id]))
                                            <i class="lg:w-2/12 w-full fas fa-times text-red mt-3"></i>
                                        @else
                                            <i class="lg:w-2/12 w-full fas fa-check text-green mt-3"></i>
                                        @endif
                                    </div>
                                </td>
                                @endif
                                <td class="text-center">
                                    @if($state == 'B')
                                        {{ is_numeric($service->month_values[$month]['amount']) ? number_format($service->month_values[$month]['amount'],0,',','.') : 'ERR' }} /
                                            <a href="{{ emt_signedRoute('sales.invoices.id', ['id' => $products->first()->sales_invoice->id]) }}">{{ $products->sum('base_line') }}</a>

                                        @if ($products->first()->sales_invoice->state_id != config('constants.states.paid'))
                                            <i class="fas fa-times text-red"></i>
                                        @else
                                            <i class="fas fa-check text-green"></i>
                                        @endif
                                    @else
                                        {{ is_numeric($service->month_values[$month]['amount']) ? number_format($service->month_values[$month]['amount'],0,',','.') : 'ERR' }}

                                    @endif
                                </td>
                            </tr>
                            @endif
                        @endforeach
                    </tbody>
                </x-table>
            </div>
            @else
                <div class="h-full">
                    <div class="alert bg-primary-300 text-white mt-3 text-center">
                        {{ __('sales.no_services') }}
                    </div>
                </div>
            @endif
        </x-slot>
        <x-slot name="buttons">
            @if($state == 'P')
            <x-button wire:click="doBilling" icon="invoice" :hideText="false">
                {{ ucfirst(__('generic.button_billing')) }}
            </x-button>
            @endif
        </x-slot>
    </x-modal>
    {{-- Objectives modal --}}
    <x-modal x-data="{ open: false }" @objectivesmodal.window="open=event.detail.open;" maxWidth="max-w-2xl" :btnCancel="true">
        <x-slot name="title">
            {{ trans_choice('sales.objectives', 2) . ' ' . $this->working_fiscal_year }}
        </x-slot>
        <x-slot name="content">
            <div class="max-h-96">
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-select query="companies" id="objective_company_id" name="objective_company_id" placeholder="{{ __('generic.choose') }}"
                        :allowClear="true" :multiple="false" wire:model.defer="objective_company_id" wire:key.defer='objective_company_id' class="lg:w-5/12 w-full lg:mr-2"></x-select>
                    <x-input skin="input_numeric" :edit="true" class="text-right" classElement="lg:w-5/12 w-full lg:mr-2" wire:model.defer="objective_amount" wire:key="objective_amount_{{ now()}}" addOn="las la-lg la-euro-sign"></x-input>
                    <div class="flex lg:w-2/12 w-full pt-1 items-center">
                        <x-button icon="save" wire:click="saveObjective" :hideText="true"></x-button>
                    </div>
                </div>
            </div>
            <div class="max-h-96 overflow-y-auto">
                <x-table class="table_bordered">
                    <thead class="text-xs table-header-group font-semibold uppercase text-slate-500 border-t border-b border-slate-200">
                        <tr>
                            <th>
                                {{ trans_choice('sales.companies', 1) }}
                            </th>
                            <th>
                                {{ __('generic.amount') }}
                            </th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody class=" text-xs divide-y divide-slate-200 border-b border-slate-200">
                        @foreach($objectives as $objective)
                            <tr>
                                <td class="">{{ $objective->company->legal_form }}</td>
                                <td class="text-center">
                                    {{ number_format($objective->amount,0,',','.') }} €
                                </td>
                                <td class="text-center">
                                    <x-button icon="edit" wire:click="editObjective({{$objective->company->id}}, {{$objective->amount}})" :hideText="true"></x-button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-table>
            </div>
        </x-slot>
        <x-slot name="buttons">
        </x-slot>
    </x-modal>
</x-app.documents>

