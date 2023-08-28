
<x-app.documents buttonsWidth="lg:w-2/3" breadcrumbsWidth="lg:w-1/3">
    @section('buttons')
        <x-search-form :placeholder="__('admin.name')" wire:model.debounce.500ms="search" />
        <x-button icon="excel" color="success" wire:click="excelExport()" :hideText="true">
            Excel
        </x-button>
        <x-button icon="new" type="a" href="{{ emt_signedRoute('admin.company.new') }}" :hideText="true">
            {{ __('generic.button_new') }}
        </x-button>
    @endsection
    @section('breadcrumbs')
        <li class="flex">Admin</li>
        <li class="flex las la-braille"></li>
        <li class="flex">{{ trans_choice('admin.companies',2) }}</li>
    @endsection
    <div class="overflow-y-auto">
        @if (length($companies) > 0)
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
                        <th wire:click="sortBy('name')">
                            @include('/layouts/sorting-icon',['vcField'=>[ __('generic.name'),'name']])
                        </th>
                        <th wire:click="sortBy('legal_form')">
                            @include('/layouts/sorting-icon',['vcField'=>[ __('generic.legal_form'),'legal_form']])
                        </th>
                        <th width="18%" wire:click="sortBy('email')">
                            @include('/layouts/sorting-icon',['vcField'=>[ __('admin.email'),'email']])
                        </th>
                        <th width="10%" wire:click="sortBy('created_at')">
                            @include('/layouts/sorting-icon',['vcField'=>[ __('admin.created'),'created_at']])
                        </th>
                    </tr>
                </thead>
                <tbody class=" text text-sm divide-y divide-slate-200 border-b border-slate-200">
                    @foreach($companies as $company)
                    <tr wire:dblclick="$emit('openUser',{{ $company ? $company->id : 0 }})">
                        <td class="text-center">
                            <label class="custom-checkbox justify-center">
                                <input type="checkbox" class="form-checkbox" wire:model.defer="selected.{{ $company->id }}" id="selected_{{ $company->id }}">
                                <span></span>
                            </label>
                        </td>
                        <td class="">
                            <a href="{{ emt_signedRoute('admin.companies.id', ['id' => $company->id]) }}" class=" text">
                                {{ $company->name }}
                            </a>
                        </td>
                        <td class="">{{ $company->legal_form }}</td>
                        <td class="">{{ $company->email }}</td>
                        <td class="text-center">{{ ($company->created_at) ? $company->created_at->format('d-m-Y'):'' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </x-table>
            <x-slot:pagination>
                {{ $companies->links('pagination::tailwind') }}
            </x-slot>
        @else
            <div class="h-full">
                <div class="alert bg-primary-300 text-white mt-3 text-center">
                    {{ __('admin.no_companies') }}
                </div>
            </div>
        @endif

    </div>
</x-app.documents>

