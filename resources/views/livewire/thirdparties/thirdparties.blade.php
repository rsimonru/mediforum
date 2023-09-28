
<x-app.documents buttonsWidth="lg:w-2/3" breadcrumbsWidth="lg:w-1/3">
    @section('buttons')
        <x-search-form :placeholder="__('admin.name_email')" wire:model.debounce.500ms="search" />
        <x-button icon="filter" @click="$dispatch('filtermodal',{open:true})" :hideText="true">
            {{ __('generic.button_filter') }}
        </x-button>
        <x-button icon="excel" color="success" wire:click="excelExport" :hideText="true">
            Excel
        </x-button>
        @can("THIRDPARTIES_CREATE")
        <x-button icon="user" type="a" href="{{ emt_signedRoute('thirdparties.thirdparty.new') }}" :hideText="true">
            {{ __('generic.button_new') }}
        </x-button>
        @endcan
    @endsection
    @section('breadcrumbs')
        <li class="flex">{{ trans_choice('generic.thirdparties', 2) }}</li>
        <li class="flex las la-braille"></li>
        <li class="flex">{{ trans_choice('generic.thirdparties', 2) }}</li>
    @endsection
    <div class="overflow-y-auto">
        @if (length($thirdparties) > 0)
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
                        <th wire:click="sortBy('legal_form')">
                            @include('/layouts/sorting-icon',['vcField'=>[ __('generic.name'), 'legal_form']])
                        </th>
                        <th width="15%" wire:click="sortBy('invoice_email')">
                            @include('/layouts/sorting-icon',['vcField'=>[ __('generic.invoice_email'),'invoice_email']])
                        </th>
                        <th width="20%" wire:click="sortBy('address')">
                            @include('/layouts/sorting-icon',['vcField'=>[ __('generic.address'), 'address']])
                        </th>
                        <th width="15%" wire:click="sortBy('town')">
                            @include('/layouts/sorting-icon',['vcField'=>[ __('generic.town'), 'town']])
                        </th>
                        <th width="10%">
                            {{ trans_choice('generic.customers', 1) }} / {{ trans_choice('generic.suppliers', 1) }}
                        </th>
                        {{-- <th width="10%" wire:click="sortBy('created_at')">
                            @include('/layouts/sorting-icon',['vcField'=>[ __('admin.created'), 'created_at']])
                        </th> --}}
                    </tr>
                </thead>
                <tbody class=" text text-sm divide-y divide-slate-200 border-b border-slate-200">
                    @foreach($thirdparties as $thirdparty)
                    <tr>
                        <td class="text-center">
                            <label class="custom-checkbox justify-center">
                                <input type="checkbox" class="form-checkbox" wire:model.defer="selected.{{ $thirdparty->id }}" id="selected_{{ $thirdparty->id }}">
                                <span></span>
                            </label>
                        </td>
                        <td class="">
                            <a href="{{ emt_signedRoute('thirdparties.thirdparties.id', ['id' => $thirdparty->id]) }}" class="text-primary">
                                {{ $thirdparty->legal_form }}
                            </a>
                        </td>
                        <td class="">{{ $thirdparty->invoice_email }}</td>
                        <td class="text-center">{{ ($thirdparty->address) }}</td>
                        <td class="text-center">{{ ($thirdparty->town) }}</td>
                        <td class="text-center">
                            @if($thirdparty->is_customer)
                            <div class="badge badge_primary uppercase text-xs">
                                {{ trans_choice('generic.customers', 1) }}
                            </div>
                            @endif
                            @if($thirdparty->is_supplier)
                            <div class="badge badge_success uppercase text-xs">
                                {{ trans_choice('generic.suppliers', 1) }}
                            </div>
                            @endif
                        </td>
                        {{-- <td class="text-center">{{ ($thirdparty->created_at) ? $thirdparty->created_at->format('d-m-Y'):'' }}</td> --}}
                    </tr>
                    @endforeach
                </tbody>
            </x-table>
            <x-slot:pagination>
                {{ $thirdparties->links('pagination::tailwind') }}
            </x-slot>
        @else
            <div class="h-full">
                <div class="alert bg-primary-300 text-white mt-3 text-center">
                    {{ __('generic.no_thirdparties') }}
                </div>
            </div>
        @endif

    </div>

    {{-- Filter modal --}}
    <x-modal x-data="{ open: false }" @filtermodal.window="open=event.detail.open;" maxWidth="max-w-2xl" :btnCancel="false">
        <x-slot name="title">
            {{ __('generic.filter') }}
        </x-slot>
        <x-slot name="content">
            <x-select label="{{ __('generic.is_customer') }}" query="yes_no" id="filter_is_customer" name="filter_is_customer" placeholder="{{ __('generic.choose') }}"
                :allowClear="true" wire:model.defer="filter_is_customer" wire:key='filter_is_customer'></x-select>
            <x-select label="{{ __('generic.is_supplier') }}" query="yes_no" id="filter_is_supplier" name="filter_is_supplier" placeholder="{{ __('generic.choose') }}"
                :allowClear="true" wire:model.defer="filter_is_supplier" wire:key='filter_is_supplier'></x-select>
        </x-slot>
        <x-slot name="buttons">
            <x-button @click="$wire.deleteFilter" icon="delete" :hideText="false">
                {{ ucfirst(__('generic.button_delete')) }}
            </x-button>
            <x-button @click="$wire.filterUsers" icon="filter" :hideText="false">
                {{ ucfirst(__('generic.button_filter')) }}
            </x-button>
        </x-slot>
    </x-modal>
</x-app.documents>

