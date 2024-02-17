
<x-app.documents buttonsWidth="lg:w-2/3" breadcrumbsWidth="lg:w-1/3">
    @section('buttons')
        <x-search-form :placeholder="__('admin.name_email')" wire:model.debounce.500ms="search" />
        <x-select query="fiscal_years" id="filter_fiscal_year0" name="filter_fiscal_year0" placeholder="{{ __('generic.choose') }}" skin="inline"
                :allowClear="false" :multiple="false" wire:model="working_fiscal_year" wire:key.defer='filter_fiscal_year0' class="w-15"></x-select>
        <x-button icon="filter" @click="$dispatch('filtermodal',{open:true})" :hideText="true">
            {{ __('generic.button_filter') }}
        </x-button>
        <x-button icon="excel" color="success" wire:click="excelExport" :hideText="true">
            Excel
        </x-button>
        @can("PROPOSALS_CREATE")
        <x-button icon="new" type="a" href="{{ emt_signedRoute('sales.proposal.new') }}" :hideText="true">
            {{ __('generic.button_new') }}
        </x-button>
        @endcan
    @endsection
    @section('breadcrumbs')
        <li class="flex">{{ __('sales.sales') }}</li>
        <li class="flex las la-braille"></li>
        <li class="flex">{{ trans_choice('sales.proposals', 2) }}</li>
    @endsection
    <div class="flex flex-col h-auto overflow-y-auto">
        <div class="flex w-full lg:h-10 lg:flex-nowrap flex-wrap">
            <div class="flex card lg:w-6/12 w-full lg:mr-2 mb-2 justify-center p-1">
                <span class="text-primary font-bold">{{ trans_choice('sales.proposals', 2) }}: {{ number_format($sumary->documents, 0, ',', '.') }}</span>
            </div>
            <div class="flex card lg:w-6/12 w-full lg:mr-2 mb-2 justify-center p-1">
                <span class="text-primary font-bold">{{ __('sales.total_amount') }}: {{ number_format($sumary->amount, 2, ',', '.') }}€</span>
            </div>
        </div>
        <div class="flex flex-col h-full overflow-y-auto">
            @if (length($proposals) > 0)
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
                            <th wire:click="sortBy('number')">
                                @include('/layouts/sorting-icon',['vcField'=>[ __('sales.proposal_number'), 'number']])
                            </th>
                            <th wire:click="sortBy('created_at')">
                                @include('/layouts/sorting-icon',['vcField'=>[ __('sales.proposal_date'), 'created_at']])
                            </th>
                            <th wire:click="sortBy('t.legal_form')">
                                @include('/layouts/sorting-icon',['vcField'=>[ trans_choice('sales.customers', 1), 't.legal_form']])
                            </th>
                            <th width="10%">
                                {{ __('sales.base_amount') }}
                            </th>
                            <th width="10%">
                                {{ __('generic.state') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class=" text text-sm divide-y divide-slate-200 border-b border-slate-200">
                        @foreach($proposals as $proposal)
                        <tr>
                            <td class="text-center">
                                <label class="custom-checkbox justify-center">
                                    <input type="checkbox" class="form-checkbox" wire:model.defer="selected.{{ $proposal->id }}" id="selected_{{ $proposal->id }}">
                                    <span></span>
                                </label>
                            </td>
                            <td class="text-center">
                                <a href="{{ emt_signedRoute('sales.proposals.id', ['id' => $proposal->id]) }}" class="text-primary">
                                    {{ $proposal->number }}
                                </a>
                            </td>
                            <td class="text-center">{{ ($proposal->created_at) ? $proposal->created_at->format('d-m-Y'):'' }}</td>
                            <td class="">{{ $proposal->thirdparty->legal_form }}</td>
                            <td class="text-center {{ ($proposal->amount < 0 ? 'text-red': '' ) }}">{{ number_format($proposal->amount, 2, ',', '.') }}€</td>
                            <td class="text-center">
                                <div class="badge badge_{{ $proposal->state->class }} uppercase text-xs">
                                    {{ $proposal->state->description }}
                                </div>
                                @if($proposal->state_id == config('constants.states.approved'))
                                    <p class="text-xs">{{ ($proposal->approved_date) ? $proposal->approved_date->format('d-m-Y'):'' }}</p>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </x-table>
                <x-slot:pagination>
                    {{ $proposals->links('pagination::tailwind') }}
                </x-slot>
            @else
                <div class="h-full">
                    <div class="alert bg-primary-300 text-white mt-3 text-center">
                        {{ __('sales.no_proposals') }}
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
                <x-select label="{{ trans_choice('generic.states', 1) }}" query="states" :parameters="['parameter1' => App\Models\Budget::class]" id="filter_states" name="filter_states" placeholder="{{ __('generic.choose') }}"
                    :allowClear="true" :multiple="true" wire:model.defer="filter_states" wire:key='filter_states' class="lg:w-1/2 w-full"></x-select>
            </div>
            <div class="flex lg:flex-nowrap flex-wrap w-full">
                <x-select label="{{ __('generic.date') }}" query="dates_proposals" id="filter_date_date" name="filter_date_date" placeholder="{{ __('generic.choose') }}"
                    :allowClear="true" wire:model.defer="filter_date.0" wire:key='filter_date_date' class="lg:w-1/2 w-full lg:mr-2"></x-select>
                <x-datepicker label="{{ __('generic.from') }}" id="filter_date_from" name="filter_date_from" wire:model.defer="filter_date.1" wire:key="filter_date_from" class="datepicker" classElement="flex-grow lg:w-1/2 w-full lg:mr-2"></x-datepicker>
                <x-datepicker label="{{ __('generic.to') }}" id="filter_date_to" name="filter_date_to" wire:model.defer="filter_date.2" wire:key="filter_date_to" class="datepicker" classElement="flex-grow lg:w-1/2 w-full"></x-datepicker>
            </div>
        </x-slot>
        <x-slot name="buttons">
            <x-button @click="$wire.deleteFilter" icon="delete" :hideText="false">
                {{ ucfirst(__('generic.button_delete')) }}
            </x-button>
            <x-button @click="$wire.filterBudgets" icon="filter" :hideText="false">
                {{ ucfirst(__('generic.button_filter')) }}
            </x-button>
        </x-slot>
    </x-modal>
</x-app.documents>

