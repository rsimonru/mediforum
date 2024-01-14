<x-app.document buttonsWidth="lg:w-2/3" breadcrumbsWidth="lg:w-1/3">
    @section('buttons')
        @if($budget_id)
            @can("EXPENSES_DELETE")
                <x-button icon="delete" color="danger" @click="$dispatch('deletemodal', {open:true})" :hideText="true">
                    {{ __('generic.button_delete') }}
                </x-button>
            @endcan
        @endif
        @can("EXPENSES_UPDATE")
            <x-button icon="save" wire:click="saveExpense" :hideText="true">
                {{ __('generic.button_save') }}
            </x-button>
        @endcan
    @endsection
    @section('breadcrumbs')
        <li class="flex">{{ __('expenses.expenses') }}</li>
        <li class="flex las la-braille"></li>
        <li class="flex"><x-button :hideText="false" type="breadcrumb" href="{{ emt_signedRoute('expenses.expenses') }}">{{ trans_choice('expenses.expenses', 2) }}</x-button></li>
        <li class="flex las la-braille"></li>
        <li class="flex">{{ ($budget_id) ? $expense->description : __('generic.new') }}</li>
    @endsection

    <div class="flex flex-col lg:flex-nowrap flex-wrap w-full overflow-y-auto h-full flex-shrink">
        <div class="flex flex-row w-full lg:flex-nowrap flex-wrap">
            <x-select label="{{ trans_choice('generic.years', 1) }}" query="fiscal_years" id="working_fiscal_year" name="working_fiscal_year" placeholder="{{ __('generic.choose') }}"
                :allowClear="false" :multiple="false" wire:model.defer="expense.fiscal_year" wire:key='working_fiscal_year' class="lg:w-3/12 w-full lg:mr-2"></x-select>
            <x-select label="{{ trans_choice('expenses.categories', 1) }}" query="expenses_categories" id="category_id" name="category_id" placeholder="{{ __('generic.choose') }}"
                :allowClear="false" :multiple="false" wire:model.defer="expense.category_id" wire:key='category_id' class="flex-grow lg:w-3/12 w-full lg:mr-2"></x-select>
            <x-input label="{{ __('generic.description') }}" skin="input_element" :edit="true" classElement="flex-grow lg:w-6/12 w-full" wire:model.defer="expense.description"></x-input>
        </div>
        <div class="flex w-full lg:flex-nowrap flex-wrap">
                <div class="grid grid-cols-6 gap-4">
                    @if ($budget_id>0)
                        @for($i = 1; $i<=12; $i++)
                            <x-input label="{{ config('constants.months.'.$i) }}" skin="input_numeric" :edit="true" class="text-right" classElement="w-full"
                                wire:model.defer="expenses.{{ $i }}.amount" addOn="las la-lg la-euro-sign"></x-input>
                        @endfor
                    @endif
                </div>
        </div>
    </div>

    {{-- Delete expense Modal --}}
    <x-modal x-data="{ open: false }" @deletemodal.window="open=event.detail.open;" maxWidth="max-w-lg" :btnCancel="true" :diposable="true">
        <x-slot name="title">
            {{ __('expenses.delete_expense') }}
        </x-slot>
        <x-slot name="content">
            {{ __('generic.sure') }}
        </x-slot>
        <x-slot name="buttons">
            <x-button wire:click="confirmDelete(true)" :hideText="false" icon="accept">
                {{ __('generic.button_accept') }}
            </x-button>
        </x-slot>
    </x-modal>
</x-app.document>
