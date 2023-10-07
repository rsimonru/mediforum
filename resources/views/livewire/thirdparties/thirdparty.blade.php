
<x-app.document buttonsWidth="lg:w-2/3" breadcrumbsWidth="lg:w-1/3">
    @section('buttons')
        @if($thirdparty_id > 0 && length($thirdparty_budgets) == 0 && length($thirdparty_invoices) == 0 && length($thirdparty_services) == 0)
            @can("THIRDPARTIES_DELETE")
            <x-button icon="delete" color="danger" @click="$dispatch('deletemodal', {open:true})" :hideText="true">
                {{ __('generic.button_delete') }}
            </x-button>
            @endcan
        @endif
        @can("THIRDPARTIES_UPDATE")
        <x-button icon="save" wire:click="saveThirdparty" :hideText="true">
            {{ __('generic.button_save') }}
        </x-button>
        @endcan
    @endsection
    @section('breadcrumbs')
        <li class="flex"><x-button :hideText="false" type="breadcrumb" href="{{ emt_signedRoute('thirdparties.thirdparties') }}">{{ trans_choice('generic.thirdparties', 2) }}</x-button></li>
        <li class="flex las la-braille"></li>
        <li class="flex">{{ ($thirdparty->id) ? $thirdparty->legal_form : __('generic.new') }}</li>
    @endsection
    <div class="flex flex-row lg:flex-nowrap flex-wrap w-full overflow-y-auto h-full flex-shrink">
        <div class="flex card lg:w-5/12 w-full lg:mr-2 mb-2 lg:mb-0">
            <div class="p-4 w-full overflow-y-auto h-full">
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-input label="{{ __('generic.name') }}" skin="input_element" :edit="true" classElement="flex-grow w-full" wire:model.defer="thirdparty.legal_form"></x-input>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-checkbox label="{{ __('generic.is_customer') }}" type="switch" class="w-full" classElement="lg:w-3/12 flex-grow lg:mr-2" value="1" wire:model.defer="thirdparty.is_customer"></x-checkbox>
                    <x-checkbox label="{{ __('generic.is_supplier') }}" type="switch" class="w-full" classElement="lg:w-3/12 flex-grow lg:mr-2" value="1" wire:model.defer="thirdparty.is_supplier"></x-checkbox>
                    <x-input label="{{ __('generic.created') }}" class="text-center" skin="input_element" classElement="flex-grow lg:w-6/12 w-full" :edit="false" :value="($thirdparty->created_at) ? $thirdparty->created_at->format('d-m-Y H:i'):'*'"></x-input>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-input label="{{ __('generic.vat') }}" skin="input_element" classElement="flex-grow lg:w-6/12 w-full lg:mr-2" wire:model.defer="thirdparty.vat"></x-input>
                    <x-checkbox label="{{ __('generic.foreign') }}" type="switch" class="w-full" classElement="lg:w-3/12 flex-grow lg:mr-2" value="1" wire:model.defer="thirdparty.foreign"></x-checkbox>
                    <x-checkbox label="{{ __('generic.tax_exempt') }}" type="switch" class="w-full" classElement="lg:w-3/12 flex-grow" value="1" wire:model.defer="thirdparty.tax_exempt"></x-checkbox>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-input label="{{ __('generic.customer_number') }}" skin="input_element" classElement="flex-grow lg:w-6/12 w-full lg:mr-2" wire:model.defer="thirdparty.customer_number"></x-input>
                    <x-input label="{{ __('generic.supplier_number') }}" skin="input_element" classElement="flex-grow lg:w-6/12 w-full" wire:model.defer="thirdparty.supplier_number"></x-input>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-input label="{{ __('generic.contact') }}" skin="input_element" classElement="flex-grow w-full" wire:model.defer="thirdparty.contact"></x-input>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-input label="Email" skin="input_element" classElement="flex-grow w-full" wire:model.defer="thirdparty.email"></x-input>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-input label="{{ __('generic.invoice_email') }}" skin="input_element" classElement="flex-grow w-full" wire:model.defer="thirdparty.invoice_email"></x-input>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-input label="{{ __('generic.address') }}" skin="input_element" classElement="flex-grow w-full" wire:model.defer="thirdparty.address"></x-input>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-input label="{{ __('generic.town') }}" skin="input_element" classElement="flex-grow w-full" wire:model.defer="thirdparty.town"></x-input>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-input label="{{ __('generic.province') }}" skin="input_element" classElement="lg:w-4/6 flex-grow w-full lg:mr-2" wire:model.defer="thirdparty.province"></x-input>
                    <x-input label="{{ __('generic.zip') }}" skin="input_element" classElement="lg:w-2/6 flex-grow w-full" wire:model.defer="thirdparty.zip"></x-input>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-input label="{{ __('generic.phone') }}" skin="input_element" classElement="lg:w-3/6 flex-grow w-full lg:mr-2" wire:model.defer="thirdparty.phone"></x-input>
                    <x-input label="{{ __('generic.mobile') }}" skin="input_element" classElement="lg:w-3/6 flex-grow w-full" wire:model.defer="thirdparty.mobile"></x-input>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap w-full">
                    <x-textarea label="{{ __('generic.observations') }}" skin="textarea-element" rows="3" classElement="flex-grow w-full" wire:model.defer="thirdparty.observations"></x-input>
                </div>
                {{-- <div class="flex flex-wrap w-full justify-end">
                    <x-button icon="save" wire:click="saveThirdparty()" :hideText="false">
                        {{ __('generic.button_save') }}
                    </x-button>
                </div> --}}
            </div>
        </div>
        @if ($thirdparty_id>0)
        <div class="flex card lg:flex-nowrap flex-wrap lg:w-7/12 w-full">
            <div class="p-4 w-full overflow-y-auto">
                <div class="tabs" x-data="{ active_tab: @entangle('active_tab').defer }">
                    <nav class="tab-nav">
                        <input type="hidden" x-model="active_tab">
                        <button class="nav-link h5 uppercase" :class="(active_tab == 'invoices') ? 'active' : ''" @click="active_tab=('invoices')">
                            {{ trans_choice('sales.invoices', 2) }} <div class="badge badge_success">{{ $thirdparty_invoices->total()  }}
                        </button>
                        <button class="nav-link h5 uppercase" :class="(active_tab == 'budgets') ? 'active' : ''" @click="active_tab=('budgets')">
                            {{ trans_choice('sales.budgets', 2) }} <div class="badge badge_success">{{ $thirdparty_budgets->total()  }}
                        </button>
                        <button class="nav-link h5 uppercase" :class="(active_tab == 'services') ? 'active' : ''" @click="active_tab=('services')">
                            {{ trans_choice('sales.services', 2) }} <div class="badge badge_success">{{ $thirdparty_services->total()  }}
                        </button>
                    </nav>
                    <div class="tab-content">
                        <div x-show="active_tab == 'invoices'" id="invoices">
                            <div class="flex flex-row w-full p-2">
                                <div class="w-full">
                                    @if ($thirdparty_id>0)
                                        @if (length($thirdparty_invoices) > 0)
                                            <x-table>
                                                <thead>
                                                    <tr>
                                                        <th wire:click="sortBy('number')">
                                                            @include('/layouts/sorting-icon',['vcField'=>[ __('sales.invoice_number'), 'number']])
                                                        </th>
                                                        <th wire:click="sortBy('invoice_date')">
                                                            @include('/layouts/sorting-icon',['vcField'=>[ __('sales.invoice_date'), 'invoice_date']])
                                                        </th>
                                                        <th width="10%">
                                                            {{ __('sales.base_amount') }}
                                                        </th>
                                                        <th width="10%">
                                                            {{ __('sales.taxes_amount') }}
                                                        </th>
                                                        <th width="10%">
                                                            {{ __('sales.total_amount') }}
                                                        </th>
                                                        <th width="10%">
                                                            {{ __('generic.state') }}
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($thirdparty_invoices as $invoice)
                                                        <tr>
                                                            <td class="text-center">
                                                                <a href="{{ emt_signedRoute('sales.invoices.id', ['id' => $invoice->id]) }}" class="text-primary">
                                                                    {{ $invoice->number }}
                                                                </a>
                                                            </td>
                                                            <td class="text-center">{{ ($invoice->invoice_date) ? $invoice->invoice_date->format('d-m-Y'):'' }}</td>
                                                            <td class="text-center">{{ number_format($invoice->base_line, 2, ',', '.') }}€</td>
                                                            <td class="text-center">{{ number_format($invoice->tax_line, 2, ',', '.') }}€</td>
                                                            <td class="text-center">{{ number_format($invoice->total_line, 2, ',', '.') }}€</td>
                                                            <td class="text-center">
                                                                <div class="badge badge_{{ $invoice->state->class }} uppercase text-xs">
                                                                    {{ $invoice->state->description }}
                                                                </div>
                                                                @if($invoice->state_id == config('constants.states.paid'))
                                                                    <p class="text-xs">{{ ($invoice->paid_date) ? $invoice->paid_date->format('d-m-Y'):'' }}</p>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </x-table>
                                            <div class="flex-shrink-0 flex gap-4 mb-1 mt-auto">
                                                <div class="flex-grow">
                                                    {{ $thirdparty_invoices->links('pagination::tailwind') }}
                                                </div>
                                            </div>
                                        @else
                                            <div class="h-full">
                                                <div class="alert bg-primary-300 text-white mt-3 text-center">
                                                    {{ __('sales.no_invoices') }}
                                                </div>
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div x-show="active_tab == 'budgets'" id="budgets">
                            <div class="flex flex-row w-full p-2">
                                <div class="w-full">
                                    @if ($thirdparty_id>0)
                                        @if (length($thirdparty_budgets) > 0)
                                            <x-table>
                                                <thead>
                                                    <tr>
                                                        <th wire:click="sortBy('number')">
                                                            @include('/layouts/sorting-icon',['vcField'=>[ __('sales.budget_number'), 'number']])
                                                        </th>
                                                        <th wire:click="sortBy('created_at')">
                                                            @include('/layouts/sorting-icon',['vcField'=>[ __('sales.budget_date'), 'created_at']])
                                                        </th>
                                                        <th width="10%">
                                                            {{ __('sales.total_amount') }}
                                                        </th>
                                                        <th width="10%">
                                                            {{ __('generic.state') }}
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($thirdparty_budgets as $budget)
                                                        <tr>
                                                            <td class="text-center">
                                                                <a href="{{ emt_signedRoute('sales.budgets.id', ['id' => $budget->id]) }}" class="text-primary">
                                                                    {{ $budget->number }}
                                                                </a>
                                                            </td>
                                                            <td class="text-center">{{ ($budget->created_at) ? $budget->created_at->format('d-m-Y'):'' }}</td>
                                                            <td class="text-center">{{ number_format($budget->amount, 2, ',', '.') }}€</td>
                                                            <td class="text-center">
                                                                <div class="badge badge_{{ $budget->state->class }} uppercase text-xs">
                                                                    {{ $budget->state->description }}
                                                                </div>
                                                                @if($budget->state_id == config('constants.states.approved'))
                                                                    <p class="text-xs">{{ ($budget->approved_date) ? $budget->approved_date->format('d-m-Y'):'' }}</p>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </x-table>
                                            <div class="flex-shrink-0 flex gap-4 mb-1 mt-auto">
                                                <div class="flex-grow">
                                                    {{ $thirdparty_budgets->links('pagination::tailwind') }}
                                                </div>
                                            </div>
                                        @else
                                            <div class="h-full">
                                                <div class="alert bg-primary-300 text-white mt-3 text-center">
                                                    {{ __('sales.no_budgets') }}
                                                </div>
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div x-show="active_tab == 'services'" id="services">
                            <div class="flex flex-row w-full p-2">
                                <div class="w-full">
                                    @if ($thirdparty_id>0)
                                        @if (length($thirdparty_services) > 0)
                                            <x-table>
                                                <thead>
                                                    <tr>
                                                        <th wire:click="sortBy('name')">
                                                            @include('/layouts/sorting-icon',['vcField'=>[ __('generic.description'), 'name']])
                                                        </th>
                                                        <th width="10%">
                                                            {{ trans_choice('generic.years', 1) }}
                                                        </th>
                                                        <th wire:click="sortBy('created_at')">
                                                            @include('/layouts/sorting-icon',['vcField'=>[ __('generic.create_date'), 'created_at']])
                                                        </th>

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($thirdparty_services as $service)
                                                        <tr>
                                                            <td class="">
                                                                <a href="{{ emt_signedRoute('sales.services.id', ['id' => $service->id]) }}" class="text-primary">
                                                                    {{ $service->name }}
                                                                </a>
                                                            </td>
                                                            <td class="text-center">{{ number_format($service->fiscal_year, 0, ',', '.') }}</td>
                                                            <td class="text-center">{{ ($service->created_at) ? $service->created_at->format('d-m-Y'):'' }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </x-table>
                                            <div class="flex-shrink-0 flex gap-4 mb-1 mt-auto">
                                                <div class="flex-grow">
                                                    {{ $thirdparty_services->links('pagination::tailwind') }}
                                                </div>
                                            </div>
                                        @else
                                            <div class="h-full">
                                                <div class="alert bg-primary-300 text-white mt-3 text-center">
                                                    {{ __('sales.no_services') }}
                                                </div>
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
    {{-- Delete thirdparty Modal --}}
    <x-modal x-data="{ open: false }" @deletemodal.window="open=event.detail.open;" maxWidth="max-w-lg" :btnCancel="true" :diposable="true">
        <x-slot name="title">
            {{ __('generic.delete_thirdparty') }}
        </x-slot>
        <x-slot name="content">
            {{ __('generic.sure') }}
        </x-slot>
        <x-slot name="buttons">
            <x-button @click="$wire.confirmDelete(true)" :hideText="false" icon="delete" color="danger">
                {{ __('generic.button_delete') }}
            </x-button>
        </x-slot>
    </x-modal>
</x-app.document>
