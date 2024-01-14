
<x-app.documents buttonsWidth="lg:w-2/3" breadcrumbsWidth="lg:w-1/3">
    @section('buttons')
        <x-search-form :placeholder="trans_choice('expenses.categories', 1)" wire:model.debounce.500ms="search" />
        <x-select query="fiscal_years" id="filter_fiscal_year0" name="filter_fiscal_year0" placeholder="{{ __('generic.choose') }}" skin="inline"
                :allowClear="false" :multiple="false" wire:model="working_fiscal_year" wire:key.defer='filter_fiscal_year0' class="w-15"></x-select>

        <x-button-dropdown class="w-40" @buttondd.window="open=event.detail.open;">
            <li class="hover:bg-slate-200">
                <a class="font-medium text-sm text-slate-600 hover:text-slate-800 flex py-1 px-3 items-center w-40" href="#0" @click="$dispatch('newcategorymodal',{open:true}); open = false" @focus="open = true" @focusout="open = false">
                    <x-icons icon="new" class="la-lg mr-2"></x-icons>{{ __('expenses.new_category') }}
                </a>
            </li>
            <li class="hover:bg-slate-200">
                <a class="font-medium text-sm text-slate-600 hover:text-slate-800 flex py-1 px-3 items-center w-40" href="#0" @click="$dispatch('copyexpensesmodal',{open:true}); open = false" @focus="open = true" @focusout="open = false">
                    <x-icons icon="copy" class="la-lg mr-2"></x-icons>{{ __('expenses.copy_expenses') }}
                </a>
            </li>
        </x-button-dropdown>

        <x-button icon="filter" @click="$dispatch('filtermodal',{open:true})" :hideText="true">
            {{ __('generic.button_filter') }}
        </x-button>
        <x-button icon="excel" color="success" wire:click="excelExport" :hideText="true">
            Excel
        </x-button>
        @can("EXPENSES_CREATE")
        <x-button icon="new" type="a" href="{{ emt_signedRoute('expenses.expense.new') }}" :hideText="true">
            {{ __('generic.button_new') }}
        </x-button>
        @endcan
    @endsection
    @section('breadcrumbs')
        <li class="flex">{{ __('expenses.expenses') }}</li>
        <li class="flex las la-braille"></li>
        <li class="flex">{{ trans_choice('expenses.expenses', 2) }}</li>
    @endsection
    <div class="flex flex-col h-auto overflow-y-auto">
        <div class="flex w-full lg:h-10 lg:flex-nowrap flex-wrap">
            <div class="flex card lg:w-3/12 w-full lg:mr-2 mb-2 justify-center p-1">
                <span class="text-primary font-bold">{{ trans_choice('expenses.expenses', 2) }}: {{ number_format($sumary->documents, 0, ',', '.') }}</span>
            </div>
            <div class="flex card lg:w-3/12 w-full lg:mr-2 mb-2 justify-center p-1">
                <span class="text-primary font-bold">{{ trans_choice('expenses.categories', 2) }}: {{ number_format($sumary->categories, 0, ',', '.') }}</span>
            </div>
            <div class="flex card lg:w-3/12 w-full lg:mr-2 mb-2 justify-center p-1">
                <span class="text-primary font-bold">{{ __('expenses.base_amount') }}: {{ number_format($sumary->amount, 2, ',', '.') }}€</span>
            </div>
        </div>
        <div class="flex flex-col h-full overflow-y-auto">
            @if (length($expenses) > 0)
                <x-table>
                    <thead class="text-xs table-header-group font-semibold uppercase text-slate-500 border-t border-b border-slate-200">
                        <tr>
                            <th class="">
                                <div class="flex justify-center">
                                    <label class="inline-flex">
                                        <span class="sr-only">Select all</span>
                                        <input type="checkbox" class="form-checkbox" autocomplete="off" x-data="selectAllData()" @click="toggleAllCheckboxes('selected')">
                                    </label>
                                </div>
                            </th>
                            <th width="45%" wire:click="sortBy('expenses_budgets.description')">
                                @include('/layouts/sorting-icon',['vcField'=>[ __('generic.description'), 'expenses_budgets.description']])
                            </th>
                            <th width="25%" wire:click="sortBy('c.name')">
                                @include('/layouts/sorting-icon',['vcField'=>[ trans_choice('expenses.categories', 1), 'c.name']])
                            </th>
                            <th width="15%">
                                {{ __('expenses.base_amount') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class=" text text-sm divide-y divide-slate-200 border-b border-slate-200">
                        @foreach($expenses as $expense)
                        <tr>
                            <td class="">
                                <label class="custom-checkbox justify-center">
                                    <input type="checkbox" class="form-checkbox" wire:model.defer="selected.{{ $expense->id }}" id="selected_{{ $expense->id }}">
                                    <span></span>
                                </label>
                            </td>
                            <td class="">
                                <a href="{{ emt_signedRoute('expenses.expenses.id', ['id' => $expense->id]) }}" class="text-primary">
                                    {{ $expense->description }}
                                </a>
                            </td>
                            <td class="text-center">
                                {{ $expense->category->name }}
                            </td>
                            <td class="text-center {{ ($expense->amount < 0 ? 'text-red': '' ) }}">{{ number_format($expense->amount, 2, ',', '.') }}€</td>
                        </tr>
                        @endforeach
                    </tbody>
                </x-table>
                <x-slot:pagination>
                    {{ $expenses->links('pagination::tailwind') }}
                </x-slot>
            @else
                <div class="h-full">
                    <div class="alert bg-primary-300 text-white mt-3 text-center">
                        {{ __('expenses.no_expenses') }}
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
                    <x-select label="{{ trans_choice('expenses.categories', 1) }}" query="expenses_categories" id="filter_categories" name="filter_categories" placeholder="{{ __('generic.choose') }}"
                        :allowClear="true" :multiple="true" wire:model.defer="filter_categories" wire:key.defer='filter_categories' class="lg:w-1/2 w-full"></x-select>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-select label="{{ __('generic.date') }}" query="dates_expenses" id="filter_date_date" name="filter_date_date" placeholder="{{ __('generic.choose') }}"
                        :allowClear="true" wire:model.defer="filter_date.0" wire:key='filter_date_date' class="flex-grow lg:w-1/3 w-full lg:mr-2"></x-select>
                    <x-datepicker label="{{ __('generic.from') }}" id="filter_date_from" name="filter_date_from" wire:model.defer="filter_date.1" wire:key="filter_date_from" class="datepicker" classElement="flex-grow lg:w-1/3 w-full lg:mr-2"></x-datepicker>
                    <x-datepicker label="{{ __('generic.to') }}" id="filter_date_to" name="filter_date_to" wire:model.defer="filter_date.2" wire:key="filter_date_to" class="datepicker" classElement="flex-grow lg:w-1/3 w-full"></x-datepicker>
                </div>
            </x-slot>
            <x-slot name="buttons">
                <x-button wire:click="deleteFilter" icon="delete" :hideText="false">
                    {{ ucfirst(__('generic.button_delete')) }}
                </x-button>
                <x-button wire:click="filterExpenses" icon="filter" :hideText="false">
                    {{ ucfirst(__('generic.button_filter')) }}
                </x-button>
            </x-slot>
        </x-modal>
        {{-- Categories modal --}}
        <x-modal x-data="{ open: false }" @newcategorymodal.window="open=event.detail.open;" maxWidth="max-w-2xl" :btnCancel="true">
            <x-slot name="title">
                {{ trans_choice('expenses.categories', 2) }}
            </x-slot>
            <x-slot name="content">
                <div class="max-h-96">
                    <div class="flex lg:flex-nowrap flex-wrap w-full">
                        <x-input label="{{ __('generic.name') }}" skin="input_element" :edit="true" classElement="flex-grow lg:w-9/12 w-full mr-2" wire:model.defer="category_name"></x-input>
                        <div class="lg:w-3/12 w-full pt-1 grid grid-cols-2 items-center gap-2">
                            <x-button icon="save" wire:click="saveCategory" :hideText="true"></x-button>
                            <x-button icon="erase" color="danger" wire:click="cleanCategory" :hideText="true"></x-button>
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
                            @foreach($categories as $category)
                                <tr>
                                    <td class="">{{ $category->name }}</td>
                                    <td class="text-center">
                                        <x-button icon="edit" wire:click="editCategory({{$category->id}}, '{{$category->name}}')" :hideText="true"></x-button>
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
        {{-- Duplicate expenses modal --}}
        <x-modal x-data="{ open: false }" @copyexpensesmodal.window="open=event.detail.open;" maxWidth="max-w-sm" :btnCancel="true">
            <x-slot name="title">
                {{ __('expenses.copy_expenses') }}
            </x-slot>
            <x-slot name="content">
                <div class="max-h-96">
                    <x-select label="{{ trans_choice('generic.years', 1) }}" query="fiscal_years" id="target_year" name="target_year" placeholder="{{ __('generic.choose') }}"
                        :allowClear="false" :multiple="false" wire:model.defer="target_year" wire:key='target_year' class="w-full"></x-select>
                </div>

            </x-slot>
            <x-slot name="buttons">
                <x-button wire:click="copyExpenses" icon="copy" :hideText="false">
                    {{ ucfirst(__('expenses.copy_expenses')) }}
                </x-button>
            </x-slot>
        </x-modal>
    </div>
    @section('js-scripts')
    <script src="/build/tinymce/tinymce.min.js"></script>
    @endsection
</x-app.documents>

