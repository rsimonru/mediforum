
<x-app.documents buttonsWidth="lg:w-2/3" breadcrumbsWidth="lg:w-1/3">
    @section('buttons')
        <x-search-form :placeholder="__('admin.name_email')" wire:model.debounce.500ms="search" />
        <x-select query="fiscal_years" id="filter_fiscal_year0" name="filter_fiscal_year0" placeholder="{{ __('generic.choose') }}" skin="inline"
            :allowClear="false" :multiple="false" wire:model="working_fiscal_year" wire:key.defer='filter_fiscal_year0' class="w-15"></x-select>
        @can("EMPLOYEES_CREATE")
        <x-button-dropdown class="w-40" @buttondd.window="open=event.detail.open;">
            <li class="hover:bg-slate-200">
                <a class="font-medium text-sm text-slate-600 hover:text-slate-800 flex py-1 px-3 items-center w-40" href="#0" @click="$dispatch('copypayrollsmodal',{open:true}); open = false" @focus="open = true" @focusout="open = false">
                    <x-icons icon="copy" class="la-lg mr-2"></x-icons>{{ __('staff.copy_payrolls') }}
                </a>
            </li>
        </x-button-dropdown>
        @endcan
        <x-button icon="users" @click="$dispatch('departmentsmodal',{open:true})" :hideText="true">
            {{ trans_choice('staff.departments', 2) }}
        </x-button>
        <x-button icon="excel" color="success" wire:click="excelExport" :hideText="true">
            Excel
        </x-button>
        @can("EMPLOYEES_CREATE")
        <x-button icon="user" type="a" href="{{ emt_signedRoute('staff.employee.new') }}" :hideText="true">
            {{ __('generic.button_new') }}
        </x-button>
        @endcan
    @endsection
    @section('breadcrumbs')
        <li class="flex">{{ trans_choice('generic.employees', 2) }}</li>
        <li class="flex las la-braille"></li>
        <li class="flex">{{ trans_choice('generic.employees', 2) }}</li>
    @endsection
    <div class="flex flex-col h-auto overflow-y-auto">
        <div class="grid lg:grid-cols-5 grid-cols-2 gap-2 h-10 mb-2">
            <div class="flex card justify-center p-1">
                <span class="text-primary font-bold">{{ trans_choice('staff.employees', 2) }}: {{ number_format($sumary->employees, 0, ',', '.') }}</span>
            </div>
            <div class="flex card justify-center p-1">
                <span class="text-primary font-bold">{{ __('staff.salary_amount') }}: {{ number_format($sumary->total_salary, 2, ',', '.') }}€</span>
            </div>
            <div class="flex card justify-center p-1">
                <span class="text-primary font-bold">{{ __('staff.social_security_amount') }}: {{ number_format($sumary->total_social_security, 2, ',', '.') }}€</span>
            </div>
            <div class="flex card justify-center p-1">
                <span class="text-primary font-bold">{{ __('staff.supplies_amount') }}: {{ number_format($sumary->total_supplies, 2, ',', '.') }}€</span>
            </div>
            <div class="flex card justify-center p-1">
                <span class="text-primary font-bold">{{ __('sales.total_amount') }}: {{ number_format($sumary->total_salary + $sumary->total_social_security + $sumary->total_supplies, 2, ',', '.') }}€</span>
            </div>
        </div>
        <div class="flex flex-col h-full overflow-y-auto">
        @if (length($employees) > 0)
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
                            @include('/layouts/sorting-icon',['vcField'=>[ __('generic.name'), 'name']])
                        </th>
                        <th width="15%">
                            {{ trans_choice('staff.departments', 1) }}
                        </th>
                        <th>{{ __('staff.salary_amount') }}</th>
                        <th>{{ __('staff.social_security_amount') }}</th>
                        <th>{{ __('staff.supplies_amount') }}</th>
                        <th>{{ __('sales.total_amount') }}</th>
                    </tr>
                </thead>
                <tbody class=" text text-sm divide-y divide-slate-200 border-b border-slate-200">
                    @foreach($employees as $employee)
                    <tr>
                        <td class="text-center">
                            <label class="custom-checkbox justify-center">
                                <input type="checkbox" class="form-checkbox" wire:model.defer="selected.{{ $employee->id }}" id="selected_{{ $employee->id }}">
                                <span></span>
                            </label>
                        </td>
                        <td class="">
                            <a href="{{ emt_signedRoute('staff.employees.id', ['id' => $employee->id]) }}" class="text-primary">
                                {{ $employee->name }} {{ $employee->surname }}
                            </a>
                        </td>
                        <td class="">{{ $employee->department->name }}</td>
                        <td class="text-center">{{ number_format($employee->total_salary, 2, ',', '.') }}</td>
                        <td class="text-center">{{ number_format($employee->total_social_security, 2, ',', '.') }}</td>
                        <td class="text-center">{{ number_format($employee->total_supplies, 2, ',', '.') }}</td>
                        <td class="text-center">{{ number_format($employee->total_salary + $employee->total_social_security + $employee->total_supplies, 2, ',', '.')}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </x-table>
            <x-slot:pagination>
                {{ $employees->links('pagination::tailwind') }}
            </x-slot>
        @else
            <div class="h-full">
                <div class="alert bg-primary-300 text-white mt-3 text-center">
                    {{ __('staff.no_employees') }}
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
            {{-- <x-select label="{{ __('generic.is_customer') }}" query="yes_no" id="filter_is_customer" name="filter_is_customer" placeholder="{{ __('generic.choose') }}"
                :allowClear="true" wire:model.defer="filter_is_customer" wire:key='filter_is_customer'></x-select>
            <x-select label="{{ __('generic.is_supplier') }}" query="yes_no" id="filter_is_supplier" name="filter_is_supplier" placeholder="{{ __('generic.choose') }}"
                :allowClear="true" wire:model.defer="filter_is_supplier" wire:key='filter_is_supplier'></x-select> --}}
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
    {{-- Departments modal --}}
    <x-modal x-data="{ open: false }" @departmentsmodal.window="open=event.detail.open;" maxWidth="max-w-2xl" :btnCancel="true">
        <x-slot name="title">
            {{ trans_choice('staff.departments', 2) }}
        </x-slot>
        <x-slot name="content">
            <div class="max-h-96">
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-input label="{{ __('generic.name') }}" skin="input_element" :edit="true" classElement="flex-grow lg:w-9/12 w-full mr-2" wire:model.defer="department_name"></x-input>
                    <div class="lg:w-3/12 w-full pt-1 grid grid-cols-2 items-center gap-2">
                        <x-button icon="save" wire:click="saveDepartment" :hideText="true"></x-button>
                        <x-button icon="erase" color="danger" wire:click="cleanDepartment" :hideText="true"></x-button>
                    </div>
                </div>
            </div>
            <div class="max-h-96 overflow-y-auto">
                <x-table class="table_bordered">
                    <thead class="text-xs table-header-group font-semibold uppercase text-slate-500 border-t border-b border-slate-200">
                        <tr>
                            <th width="85%">
                                {{ __('generic.name') }}
                            </th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody class=" text-xs divide-y divide-slate-200 border-b border-slate-200">
                        @foreach($departments as $department)
                            <tr>
                                <td class="">{{ $department->name }}</td>
                                <td class="text-center">
                                    <x-button icon="edit" wire:click="editDepartment({{$department->id}}, '{{$department->name}}')" :hideText="true"></x-button>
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
    {{-- Duplicate payrolls modal --}}
    <x-modal x-data="{ open: false }" @copypayrollsmodal.window="open=event.detail.open;" maxWidth="max-w-sm" :btnCancel="true">
        <x-slot name="title">
            {{ __('staff.copy_payrolls') }}
        </x-slot>
        <x-slot name="content">
            <div class="max-h-96">
                <x-select label="{{ trans_choice('generic.years', 1) }}" query="fiscal_years" id="target_year" name="target_year" placeholder="{{ __('generic.choose') }}"
                    :allowClear="false" :multiple="false" wire:model.defer="target_year" wire:key='target_year' class="w-full"></x-select>
            </div>
            (*) {{ __('staff.only_new_payrolls_copied') }}
        </x-slot>
        <x-slot name="buttons">
            <x-button wire:click="copyPayrolls" icon="copy" :hideText="false">
                {{ ucfirst(__('staff.copy_payrolls')) }}
            </x-button>
        </x-slot>
    </x-modal>
</x-app.documents>

