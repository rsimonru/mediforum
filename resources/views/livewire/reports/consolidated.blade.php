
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
        <li class="flex">{{ __('expenses.expenses_company') }}</li>
    @endsection
    <div class="flex flex-col h-auto overflow-y-auto">
        <div class="flex w-full lg:h-10 lg:flex-nowrap flex-wrap">
            <div class="flex card lg:w-2/12 w-full lg:mr-2 mb-2 justify-center p-1">
                <span class="text-primary font-bold text-xs">{{ trans_choice('sales.objectives', 1) }}: {{ number_format($objectives_summary->total_amount, 2, ',', '.') }}€</span>
            </div>
            <div class="flex card lg:w-2/12 w-full lg:mr-2 mb-2 justify-center p-1">
                <span class="text-primary font-bold text-xs">{{ __('sales.total_forecast') }}: {{ number_format($projects_summary->total_months, 2, ',', '.') }}€</span>
            </div>
            <div class="flex card lg:w-2/12 w-full lg:mr-2 mb-2 justify-center p-1">
                <span class="text-primary font-bold text-xs">{{ __('staff.payrolls_total') }}: {{ number_format($payrolls_summary->total_salary+$payrolls_summary->total_social_security+$payrolls_summary->total_supplies, 2, ',', '.') }}€</span>
            </div>
            <div class="flex card lg:w-2/12 w-full lg:mr-2 mb-2 justify-center p-1">
                <span class="text-primary font-bold text-xs">{{ __('expenses.miscellaneous_expenses') }}: {{ number_format($expenses_summary->amount, 2, ',', '.') }}€</span>
            </div>
            <div class="flex card lg:w-2/12 w-full lg:mr-2 mb-2 justify-center p-1">
                <span class="text-primary font-bold text-xs">{{ __('expenses.expenses_total') }}: {{ number_format($payrolls_summary->total_salary+$payrolls_summary->total_social_security+$payrolls_summary->total_supplies + $expenses_summary->amount, 2, ',', '.') }}€</span>
            </div>
            <div class="flex card lg:w-2/12 w-full lg:mr-2 mb-2 justify-center p-1">
                <span class="text-primary font-bold text-xs">{{ __('generic.result') }}: {{ number_format($projects_summary->total_months - ($payrolls_summary->total_salary+$payrolls_summary->total_social_security+$payrolls_summary->total_supplies + $expenses_summary->amount), 2, ',', '.') }}€</span>
            </div>
        </div>
        <div class="flex flex-col h-full overflow-y-auto">
            @if (length($companies) > 0)
                <x-table>
                    <thead class="text-xs table-header-group font-semibold uppercase text-slate-500 border-t border-b border-slate-200">
                        <tr>
                            <th wire:click="sortBy('legal_form')">
                                @include('/layouts/sorting-icon',['vcField'=>[ trans_choice('sales.companies', 1), 'legal_form']])
                            </th>
                            <th width="12%">
                                {{ trans_choice('sales.objectives', 1) }}
                            </th>
                            <th width="12%">
                                {{ __('sales.total_forecast') }}
                            </th>
                            <th width="12%">
                                {{ __('staff.payrolls_total') }}
                            </th>
                            <th width="12%">
                                {{ __('expenses.miscellaneous_expenses') }}
                            </th>
                            <th width="12%">
                                {{ __('expenses.expenses_total') }}
                            </th>
                            <th width="12%">
                                {{ __('generic.result') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class=" text text-sm divide-y divide-slate-200 border-b border-slate-200">
                        @foreach($companies as $company)
                        @php
                            $payrolls_total = ($payrolls[$company->id]->salary ?? 0) + ($payrolls[$company->id]->social_security ?? 0) + ($payrolls[$company->id]->supplies ?? 0) ;
                            $expenses_total = $payrolls_total + ($expenses[$company->id]->base_line ?? 0);
                            $result = ($projects[$company->id]->total_months ?? 0) - $expenses_total;
                        @endphp
                        <tr>
                            <td class="">{{ $company->legal_form }}</td>
                            <td class="text-center">{{ number_format($objectives[$company->id]->amount ?? 0, 2, ',', '.') }}€</td>
                            <td class="text-center">{{ number_format($projects[$company->id]->total_months ?? 0, 2, ',', '.') }}€</td>
                            <td class="text-center">{{ number_format($payrolls_total, 2, ',', '.') }}€</td>
                            <td class="text-center">{{ number_format($expenses[$company->id]->base_line ?? 0, 2, ',', '.') }}€</td>
                            <td class="text-center">{{ number_format($expenses_total, 2, ',', '.') }}€</td>
                            <td class="text-center {{ ($result < 0) ? 'text-red' : (($result == 0) ? '' : 'text-green') }}">
                                {{ number_format($result, 2, ',', '.') }}€
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </x-table>
                {{-- <x-slot:pagination>
                    {{ $companies->links('pagination::tailwind') }}
                </x-slot> --}}
            @else
                <div class="h-full">
                    <div class="alert bg-primary-300 text-white mt-3 text-center">
                        {{ __('expenses.no_expenses') }}
                    </div>
                </div>
            @endif

        </div>
    </div>

</x-app.documents>

