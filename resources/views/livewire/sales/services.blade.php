
<x-app.documents buttonsWidth="lg:w-2/3" breadcrumbsWidth="lg:w-1/3">
    @section('buttons')
        <x-search-form :placeholder="__('sales.name_customer')" wire:model.debounce.500ms="search" />
        <x-select query="fiscal_years" id="filter_fiscal_year0" name="filter_fiscal_year0" placeholder="{{ __('generic.choose') }}" skin="inline"
                :allowClear="false" :multiple="false" wire:model="working_fiscal_year" wire:key.defer='filter_fiscal_year0' class="w-15"></x-select>

        <x-button icon="copy" @click="$dispatch('copymodal',{open:true})" :hideText="true">
            {{ __('generic.button_copy') }}
        </x-button>
        <x-button icon="filter" @click="$dispatch('filtermodal',{open:true})" :hideText="true">
            {{ __('generic.button_filter') }}
        </x-button>
        <x-button icon="excel" color="success" wire:click="excelExport" :hideText="true">
            Excel
        </x-button>
        {{-- @can("INVOICES_CREATE") --}}
        <x-button icon="new" type="a" href="{{ emt_signedRoute('sales.service.new') }}" :hideText="true">
            {{ __('generic.button_new') }}
        </x-button>
        {{-- @endcan --}}
    @endsection
    @section('breadcrumbs')
        <li class="flex">{{ __('sales.sales') }}</li>
        <li class="flex las la-braille"></li>
        <li class="flex">{{ trans_choice('sales.services', 2) }}</li>
    @endsection
    <div class="flex flex-col h-auto overflow-y-auto">
        <div class="flex flex-col h-full overflow-y-auto">
            @if (length($services) > 0)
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
                            <th width="10%" wire:click="sortBy('id')">
                                @include('/layouts/sorting-icon',['vcField'=>[ 'ID' ,'id']])
                            </th>
                            <th width="35%" wire:click="sortBy('name')">
                                @include('/layouts/sorting-icon',['vcField'=>[ __('generic.name'), 'name']])
                            </th>
                            <th width="30%" wire:click="sortBy('t.legal_form')">
                                @include('/layouts/sorting-icon',['vcField'=>[ trans_choice('sales.customers', 1), 't.legal_form']])
                            </th>
                            <th>
                                {{ __('generic.amount') }} (min-max)
                            </th>
                            <th width="10%" wire:click="sortBy('created_at')">
                                @include('/layouts/sorting-icon',['vcField'=>[ __('admin.created'),'created_at']])
                            </th>
                        </tr>
                    </thead>
                    <tbody class=" text text-sm divide-y divide-slate-200 border-b border-slate-200">
                        @foreach($services as $service)
                        <tr>
                            <td class="text-center">
                                <label class="custom-checkbox justify-center">
                                    <input type="checkbox" class="form-checkbox" wire:model.defer="selected.{{ $service->id }}" id="selected_{{ $service->id }}">
                                    <span></span>
                                </label>
                            </td>
                            <td class="text-center">
                                {{ $service->id }}
                            </td>
                            <td class="">
                                <a href="{{ emt_signedRoute('sales.services.id', ['id' => $service->id]) }}" class="text-primary">
                                    {{ $service->name }}
                                </a>
                            </td>
                            <td class="">
                                <a href="{{ emt_signedRoute('sales.services.id', ['id' => $service->id]) }}" class="text-primary">
                                    {{ $service->thirdparty->legal_form }}
                                </a>
                            </td>
                            {{-- <td class="">{{ $service->description }}</td> --}}
                            <td class="text-center">{{ number_format(min(array_column($service->month_values, 'amount')),2,',','.') }} / {{ number_format(max(array_column($service->month_values, 'amount')),2,',','.') }}</td>
                            <td class="text-center">{{ ($service->created_at) ? $service->created_at->format('d-m-Y'):'' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </x-table>
                <x-slot:pagination>
                    {{ $services->links('pagination::tailwind') }}
                </x-slot>
            @else
                <div class="h-full">
                    <div class="alert bg-primary-300 text-white mt-3 text-center">
                        {{ __('sales.no_services') }}
                    </div>
                </div>
            @endif

        </div>
    </div>

    {{-- Copy modal --}}
    <x-modal x-data="{ open: false }" @copymodal.window="open=event.detail.open;" maxWidth="max-w-xl" :btnCancel="true">
        <x-slot name="title">
            {{ __('sales.copy_services') }}
        </x-slot>
        <x-slot name="content">
            <div class="flex lg:flex-nowrap flex-wrap w-full">
                <x-select label="{{ trans_choice('generic.years', 1) }}" query="fiscal_years" id="copy_fiscal_year" name="copy_fiscal_year" placeholder="{{ __('generic.choose') }}"
                :allowClear="false" :multiple="false" wire:model="copy_fiscal_year" wire:key.defer='copy_fiscal_year' class="lg:w-1/2 w-full"></x-select>
            </div>
        </x-slot>
        <x-slot name="buttons">
            <x-button wire:click="copyServices" icon="copy" :hideText="false">
                {{ ucfirst(__('sales.copy_services')) }}
            </x-button>
        </x-slot>
    </x-modal>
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
    {{-- Filter modal --}}
</x-app.documents>

