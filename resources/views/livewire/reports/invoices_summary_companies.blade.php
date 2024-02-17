
<x-app.documents buttonsWidth="lg:w-2/3" breadcrumbsWidth="lg:w-1/3">
    @section('buttons')
        {{-- <x-search-form :placeholder="trans_choice('sales.companies', 1)" wire:model.debounce.500ms="search" /> --}}
        <x-select query="fiscal_years" id="filter_fiscal_year0" name="filter_fiscal_year0" placeholder="{{ __('generic.choose') }}" skin="inline"
                :allowClear="false" :multiple="false" wire:model="working_fiscal_year" wire:key.defer='filter_fiscal_year0' class="w-15"></x-select>
        <x-button icon="excel" color="success" wire:click="excelExport" :hideText="true">
            Excel
        </x-button>
    @endsection
    @section('breadcrumbs')
        <li class="flex">{{ __('sales.reports') }}</li>
        <li class="flex las la-braille"></li>
        <li class="flex">{{ __('sales.billing_company') }}</li>
    @endsection
    <div class="flex flex-col h-auto overflow-y-auto">
        <div class="flex w-full lg:h-10 lg:flex-nowrap flex-wrap">
            <div class="flex card lg:w-2/12 w-full lg:mr-2 mb-2 justify-center p-1">
                <span class="text-primary font-bold text-xs">{{ __('sales.base_amount') }}: {{ number_format($sumary->base_line, 2, ',', '.') }}€</span>
            </div>
            <div class="flex card lg:w-2/12 w-full lg:mr-2 mb-2 justify-center p-1">
                <span class="text-primary font-bold text-xs">{{ trans_choice('sales.taxes_amount', 2) }}: {{ number_format($sumary->tax_line, 0, ',', '.') }}</span>
            </div>
            <div class="flex card lg:w-2/12 w-full lg:mr-2 mb-2 justify-center p-1">
                <span class="text-primary font-bold text-xs">{{ __('sales.total_invoiced') }}: {{ number_format($sumary->total_line, 2, ',', '.') }}€</span>
            </div>
            <div class="flex card lg:w-2/12 w-full lg:mr-2 mb-2 justify-center p-1">
                <span class="text-primary font-bold text-xs">{{ __('sales.total_charged') }}: {{ number_format($sumary->total_paid, 2, ',', '.') }}€</span>
            </div>
            <div class="flex card lg:w-2/12 w-full lg:mr-2 mb-2 justify-center p-1">
                <span class="text-primary font-bold text-xs">{{ __('sales.total_pending') }}: {{ number_format($sumary->total_line-$sumary->total_paid, 2, ',', '.') }}€</span>
            </div>
            <div class="flex card lg:w-2/12 w-full lg:mr-2 mb-2 justify-center p-1">
                <span class="text-primary font-bold text-xs">{{ __('sales.total_forecast') }}: {{ number_format($projects_summary->total_months, 2, ',', '.') }}€</span>
            </div>
            <div class="flex card lg:w-2/12 w-full mb-2 justify-center p-1">
                <span class="text-primary font-bold text-xs">{{ trans_choice('sales.objectives', 1) }}: {{ number_format($objectives_summary->total_amount, 2, ',', '.') }}€</span>
            </div>
        </div>
        <div class="flex flex-col h-full overflow-y-auto">
            @if (length($invoices) > 0)
                <x-table>
                    <thead class="text-xs table-header-group font-semibold uppercase text-slate-500 border-t border-b border-slate-200">
                        <tr>
                            <th wire:click="sortBy('legal_form')">
                                @include('/layouts/sorting-icon',['vcField'=>[ trans_choice('sales.companies', 1), 'legal_form']])
                            </th>
                            <th width="10%">
                                {{ __('sales.base_amount') }}
                            </th>
                            <th width="10%">
                                {{ __('sales.taxes_amount') }}
                            </th>
                            <th width="10%">
                                {{ __('sales.total_invoiced') }}
                            </th>
                            <th width="10%">
                                {{ __('sales.total_charged') }}
                            </th>
                            <th width="10%">
                                {{ __('sales.total_pending') }}
                            </th>
                            <th width="10%">
                                {{ __('sales.total_forecast') }}
                            </th>
                            <th width="10%">
                                {{ trans_choice('sales.objectives', 1) }}
                            </th>
                            <th width="10%" wire:click="sortBy('base_line')">
                                @include('/layouts/sorting-icon',['vcField'=>[ '% Total', 'base_line']])
                            </th>
                        </tr>
                    </thead>
                    <tbody class=" text text-sm divide-y divide-slate-200 border-b border-slate-200">
                        @foreach($invoices as $invoice)
                        <tr>
                            <td class="">{{ $invoice->legal_form }}</td>
                            <td class="text-center {{ ($invoice->base_line < 0 ? 'text-red': '' ) }}">{{ number_format($invoice->base_line, 2, ',', '.') }}€</td>
                            <td class="text-center">{{ number_format($invoice->tax_line, 2, ',', '.') }}€</td>
                            <td class="text-center {{ ($invoice->total_line < 0 ? 'text-red': '' ) }}">{{ number_format($invoice->total_line, 2, ',', '.') }}€</td>
                            <td class="text-center {{ ($invoice->total_line < 0 ? 'text-red': '' ) }}">{{ number_format($invoice->total_paid, 2, ',', '.') }}€</td>
                            <td class="text-center {{ ($invoice->total_line < 0 ? 'text-red': '' ) }}">{{ number_format($invoice->total_line - $invoice->total_paid, 2, ',', '.') }}€</td>
                            <td class="text-center">{{ number_format($projects[$invoice->id]->total_months ?? 0, 2, ',', '.') }}€</td>
                            <td class="text-center">{{ number_format($objectives[$invoice->id]->amount ?? 0, 2, ',', '.') }}€</td>
                            <td class="text-center {{ ($invoice->total_line < 0 ? 'text-red': '' ) }}">{{ number_format($invoice->total_line/$sumary->total_line*100, 2, ',', '.') }} %</td>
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

</x-app.documents>

