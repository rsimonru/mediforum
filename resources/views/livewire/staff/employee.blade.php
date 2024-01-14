<x-app.document buttonsWidth="lg:w-2/3" breadcrumbsWidth="lg:w-1/3">
    @section('buttons')
        <x-select query="fiscal_years" id="filter_fiscal_year0" name="filter_fiscal_year0" placeholder="{{ __('generic.choose') }}" skin="inline"
            :allowClear="false" :multiple="false" wire:model="working_fiscal_year" wire:key='filter_fiscal_year0' class="w-15"></x-select>
        @if($employee_id > 0)
            @can("EMPLOYEES_DELETE")
            <x-button icon="delete" color="danger" @click="$dispatch('deletemodal', {open:true})" :hideText="true">
                {{ __('generic.button_delete') }}
            </x-button>
            @endcan
        @endif
        @can("EMPLOYEES_UPDATE")
        <x-button icon="save" wire:click="saveEmployee" :hideText="true">
            {{ __('generic.button_save') }}
        </x-button>
        @endcan
    @endsection
    @section('breadcrumbs')
        <li class="flex"><x-button :hideText="false" type="breadcrumb" href="{{ emt_signedRoute('staff.employees') }}">{{ __('generic.staff') }}</x-button></li>
        <li class="flex las la-braille"></li>
        <li class="flex">{{ ($employee->id) ? $employee->name : __('generic.new') }}</li>
    @endsection
    <div class="flex flex-row lg:flex-nowrap flex-wrap w-full overflow-y-auto h-full flex-shrink">
        <div class="flex card lg:w-5/12 w-full lg:mr-2 mb-2 lg:mb-0">
            <div class="p-4 w-full overflow-y-auto h-full">
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-input label="{{ __('generic.created') }}" class="text-center" skin="input_element" classElement="lg:w-6/12 w-full lg:mr-2" :edit="false" :value="($employee->created_at) ? $employee->created_at->format('d-m-Y H:i'):'*'"></x-input>
                    <x-select label="{{ trans_choice('staff.departments', 1) }}" query="employees_departments" id="department_id" name="department_id" placeholder="{{ __('generic.choose') }}"
                    :allowClear="false" :multiple="false" wire:model.defer="employee.department_id" wire:key='department_id' class="lg:w-6/12 w-full"></x-select>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-input label="{{ __('generic.name') }}" skin="input_element" :edit="true" classElement="flex-grow w-full" wire:model.defer="employee.name"></x-input>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-input label="{{ __('generic.surname') }}" skin="input_element" :edit="true" classElement="flex-grow w-full" wire:model.defer="employee.surname"></x-input>
                </div>
                <div class="flex flex-nowrap w-full">
                    <x-input label="{{ __('generic.vat') }}" skin="input_element" classElement="flex-grow w-6/12 mr-2" wire:model.defer="employee.vat"></x-input>
                    <x-input label="{{ __('staff.social_security_number') }}" skin="input_element" classElement="flex-grow w-6/12" wire:model.defer="employee.ss_number"></x-input>
                </div>
                <div class="flex flex-nowrap w-full">
                    <x-datepicker label="{{ __('staff.start_date') }}" id="start_date" name="start_date" wire:model.defer="employee.start_date" wire:key="start_date"
                        class="datepicker" classElement="flex flex-grow w-6/12 mr-2"></x-datepicker>
                    <x-datepicker label="{{ __('staff.end_date') }}" id="end_date" name="end_date" wire:model.defer="employee.end_date" wire:key="end_date"
                        class="datepicker" classElement="flex flex-grow w-6/12"></x-datepicker>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-input label="Email" skin="input_element" classElement="flex-grow lg:w-4/6 w-full lg:mr-2" wire:model.defer="employee.email"></x-input>
                    <x-input label="{{ __('generic.phone') }}" skin="input_element" classElement="lg:w-2/6 flex-grow w-full" wire:model.defer="employee.phone"></x-input>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-input label="{{ __('generic.address') }}" skin="input_element" classElement="flex-grow w-full" wire:model.defer="employee.address"></x-input>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-input label="{{ __('generic.town') }}" skin="input_element" classElement="flex-grow w-full" wire:model.defer="employee.town"></x-input>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-input label="{{ __('generic.province') }}" skin="input_element" classElement="lg:w-4/6 flex-grow w-full lg:mr-2" wire:model.defer="employee.province"></x-input>
                    <x-input label="{{ __('generic.zip') }}" skin="input_element" classElement="lg:w-2/6 flex-grow w-full" wire:model.defer="employee.zip"></x-input>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-textarea label="{{ __('generic.observations') }}" skin="textarea-element" rows="3" classElement="flex-grow w-full" wire:model.defer="employee.observations"></x-input>
                </div>
                {{-- <div class="flex flex-wrap w-full justify-end">
                    <x-button icon="save" wire:click="saveEmployee()" :hideText="false">
                        {{ __('generic.button_save') }}
                    </x-button>
                </div> --}}
            </div>
        </div>
        @if ($employee_id>0)
        <div class="flex card lg:flex-nowrap flex-wrap lg:w-7/12 w-full">
            <div class="p-4 w-full overflow-y-auto">
                <div class="tabs" x-data="{ active_tab: @entangle('active_tab').defer }">
                    <nav class="tab-nav">
                        <input type="hidden" x-model="active_tab">
                        <button class="nav-link h5 uppercase" :class="(active_tab == 'payrolls') ? 'active' : ''" @click="active_tab=('payrolls')">
                            {{ trans_choice('staff.payrolls', 2) }} {{ $working_fiscal_year }}
                        </button>
                        <button class="nav-link h5 uppercase" :class="(active_tab == 'summaries') ? 'active' : ''" @click="active_tab=('summaries')">
                            {{ __('staff.year_summary') }} <div class="badge badge_success">{{ length($payrolls_summaries) }}</div>
                        </button>
                    </nav>
                    <div class="tab-content">
                        <div x-show="active_tab == 'payrolls'" id="payrolls">
                            <div class="flex flex-row w-full p-2">
                                <div class="w-full">
                                    @if ($employee_id>0)
                                        @for($i = 1; $i<=12; $i++)
                                            <div class="grid grid-cols-4 gap-2">
                                                <div class="flex items-center w-full">{{ config('constants.months.'.$i) }}</div>
                                                <x-input label="{{ __('staff.salary_amount') }}" skin="input_numeric" :edit="true" class="text-right" classElement="w-full"
                                                    wire:model.defer="employee_payrolls.{{ $i }}.salary" addOn="las la-lg la-euro-sign"></x-input>
                                                <x-input label="{{ __('staff.social_security_amount') }}" skin="input_numeric" :edit="true" class="text-right" classElement="w-full"
                                                    wire:model.defer="employee_payrolls.{{ $i }}.social_security" addOn="las la-lg la-euro-sign"></x-input>
                                                <x-input label="{{ __('staff.supplies_amount') }}" skin="input_numeric" :edit="true" class="text-right" classElement="w-full"
                                                    wire:model.defer="employee_payrolls.{{ $i }}.supplies" addOn="las la-lg la-euro-sign"></x-input>
                                            </div>
                                        @endfor
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div x-show="active_tab == 'summaries'" id="summaries" class='mt-2'>
                            @if (length($payrolls_summaries) > 0)
                                <div class="w-full">
                                    <x-table class="table_bordered w-full">
                                        <thead class="text-xs table-header-group font-semibold uppercase text-slate-500 border-t border-b border-slate-200">
                                            <tr>
                                                <th>{{ trans_choice('generic.years', 1) }}</th>
                                                <th>{{ __('staff.salary_amount') }}</th>
                                                <th>{{ __('staff.social_security_amount') }}</th>
                                                <th>{{ __('staff.supplies_amount') }}</th>
                                                <th>{{ __('sales.total_amount') }}</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody class=" text-xs divide-y divide-slate-200 border-b border-slate-200">
                                            @php
                                                $total_salary = 0;
                                                $total_social_security = 0;
                                                $total_supplies = 0;
                                            @endphp
                                            @foreach($payrolls_summaries as $summary)
                                                @php
                                                    $total_salary += $summary->total_salary;
                                                    $total_social_security += $summary->total_social_security;
                                                    $total_supplies += $summary->total_supplies;
                                                @endphp
                                                <tr>
                                                    <td class="text-center">{{ $summary->fiscal_year }}</td>
                                                    <td class="text-center">{{ number_format($summary->total_salary, 2, ',', '.') }}</td>
                                                    <td class="text-center">{{ number_format($summary->total_social_security, 2, ',', '.') }}</td>
                                                    <td class="text-center">{{ number_format($summary->total_supplies, 2, ',', '.') }}</td>
                                                    <td class="text-center">{{ number_format($summary->total_salary + $summary->total_social_security + $summary->total_supplies, 2, ',', '.')}}</td>
                                                    <td class="text-center"><x-button icon="delete" color="danger" @click="$wire.$set('payroll_year', {{ $summary->fiscal_year }}), $dispatch('deletepayrollsmodal', {open:true})" :hideText="true"></x-button></td>
                                                </tr>
                                            @endforeach
                                            <thead class="text-xs table-header-group font-semibold uppercase text-slate-500 border-t border-b border-slate-200">
                                                <tr>
                                                    <th class="text-center">{{ __('sales.total_amount') }}</th>
                                                    <th class="text-center">{{ number_format($total_salary, 2, ',', '.') }}</th>
                                                    <th class="text-center">{{ number_format($total_social_security, 2, ',', '.') }}</th>
                                                    <th class="text-center">{{ number_format($total_supplies, 2, ',', '.') }}</th>
                                                    <th class="text-center">{{ number_format($total_salary + $total_social_security + $total_supplies, 2, ',', '.')}}</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                        </tbody>
                                    </x-table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
    {{-- Delete employee Modal --}}
    <x-modal x-data="{ open: false }" @deletemodal.window="open=event.detail.open;" maxWidth="max-w-lg" :btnCancel="true" :diposable="true">
        <x-slot name="title">
            {{ __('staff.delete_employee') }}
        </x-slot>
        <x-slot name="content">
            {{ __('staff.sure_employee_delete') }}
        </x-slot>
        <x-slot name="buttons">
            <x-button @click="$wire.confirmDelete(true)" :hideText="false" icon="delete" color="danger">
                {{ __('generic.button_delete') }}
            </x-button>
        </x-slot>
    </x-modal>
    {{-- Delete employee payrolls Modal --}}
    <x-modal x-data="{ open: false }" @deletepayrollsmodal.window="open=event.detail.open;" maxWidth="max-w-lg" :btnCancel="true" :diposable="true">
        <x-slot name="title">
            {{ __('staff.delete_payrolls') }}
        </x-slot>
        <x-slot name="content">
            {{ __('staff.sure_payrolls_delete') }}
        </x-slot>
        <x-slot name="buttons">
            <x-button @click="$wire.confirmDeletePayrolls(true)" :hideText="false" icon="delete" color="danger">
                {{ __('generic.button_delete') }}
            </x-button>
        </x-slot>
    </x-modal>
</x-app.document>
