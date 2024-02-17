<x-app.document buttonsWidth="lg:w-2/3" breadcrumbsWidth="lg:w-1/3">
    @section('buttons')
        @if($proposal->id)
            @if($proposal->state_id != config('constants.states.approved'))
                @can("PROPOSALS_DELETE")
                    <x-button icon="delete" color="danger" @click="$dispatch('deletemodal', {open:true})" :hideText="true">
                        {{ __('generic.button_delete') }}
                    </x-button>
                @endcan
            @endif
            <x-button icon="send" @click="$dispatch('sendmodal', {open:true})" :hideText="false">
                {{ __('generic.button_send') }}
            </x-button>
            <x-button icon="pdf" wire:click="generatePDF" :hideText="false">
                {{ __('generic.button_print') }}
            </x-button>
        @endif
        @can("PROPOSALS_UPDATE")
            <x-button icon="save" @click="$dispatch('createbudgetmodal', {open:true})" :hideText="false">
                {{ __('sales.create_budget') }}
            </x-button>
            <x-button icon="save" wire:click="saveProposal" :hideText="false">
                {{ __('generic.button_save') }}
            </x-button>
        @endcan
    @endsection
    @section('breadcrumbs')
        <li class="flex">{{ __('sales.sales') }}</li>
        <li class="flex las la-braille"></li>
        <li class="flex"><x-button :hideText="false" type="breadcrumb" href="{{ emt_signedRoute('sales.proposals') }}">{{ trans_choice('sales.proposals', 2) }}</x-button></li>
        <li class="flex las la-braille"></li>
        <li class="flex">{{ ($proposal->id) ? $proposal->number : __('generic.new') }}</li>
    @endsection

    <div class="flex flex-row lg:flex-nowrap flex-wrap w-full overflow-y-auto h-full flex-shrink">
        <div class="flex card w-full mb-2 lg:mb-0">
            <div class="p-4 w-full">
                <div class="tabs" x-data="{ active_tab: @entangle('active_tab').defer }">
                    <nav class="tab-nav">
                        <input type="hidden" x-model="active_tab">
                        <button class="nav-link h5 uppercase" :class="(active_tab == 'general') ? 'active' : ''" @click="active_tab=('general')">
                            {{ __('admin.general') }}
                        </button>
                    </nav>
                    <div class="tab-content mt-2">
                        <div x-show="active_tab == 'general'" id="general">
                            <div class="flex lg:flex-nowrap flex-wrap w-full">
                                <div class="flex flex-wrap lg:w-6/12 w-full lg:mr-2">
                                    <div class="flex lg:flex-nowrap flex-wrap w-full">
                                        <x-input label="{{ __('sales.proposal_number') }}" skin="input_element" :edit="false" classElement="flex-grow lg:w-3/12 w-full lg:mr-2" value="{{ $proposal->number }}"></x-input>
                                        <x-select label="{{ trans_choice('generic.years', 1) }}" query="fiscal_years" id="fiscal_year" name="fiscal_year" placeholder="{{ __('generic.choose') }}"
                                            :allowClear="false" :multiple="false" wire:model.defer="proposal.fiscal_year" wire:key='fiscal_year' class="lg:w-3/12 w-full lg:mr-2"></x-select>
                                        <x-input label="{{ __('sales.proposal_date') }}" skin="input_element" :edit="false" classElement="flex-grow lg:w-3/12 w-full lg:mr-2" value="{{ $proposal->created_at ? $proposal->created_at->format('d-m-Y') : null }}"></x-input>
                                        <x-datepicker label="{{ __('sales.notice_date') }}" id="notice_date" name="notice_date" wire:model.defer="proposal.notice_date" wire:key="notice_date"
                                            class="datepicker" classElement="flex-grow lg:w-3/12 w-full" addOn="las la-lg la-calendar"></x-datepicker>
                                    </div>
                                    <div class="flex lg:flex-nowrap flex-wrap w-full">
                                        <x-select label="{{ trans_choice('generic.states', 1) }}" query="states" :parameters="['parameter1' => App\Models\Proposal::class]" id="state_id" name="state_id" placeholder="{{ __('generic.choose') }}"
                                            :allowClear="false" :multiple="false" wire:model.defer="proposal.state_id" wire:key='state_id' class="lg:w-4/12 w-full lg:mr-2"></x-select>
                                        <x-datepicker label="{{ __('generic.approval_date') }}" id="approved_date" name="approved_date" wire:model.defer="proposal.approved_date" wire:key="approved_date"
                                            class="datepicker" classElement="flex-grow lg:w-4/12 w-full lg:mr-2" addOn="las la-lg la-calendar"></x-datepicker>
                                        <x-input label="{{ __('generic.amount') }}" skin="input_numeric" :edit="true" class="text-right" classElement="flex-grow lg:w-4/12 w-full" wire:model.defer="line.amount" addOn="las la-lg la-euro-sign"></x-input>
                                    </div>
                                </div>
                                <div class="flex flex-wrap lg:w-6/12 w-full justify-items-start">
                                    <div class="flex lg:flex-nowrap flex-wrap w-full">
                                        <x-select label="{{ trans_choice('sales.customers', 1) }}" query="thirdparties" :parameters="['parameter1'=> 1 ]" id="thirdparty_id" name="thirdparty_id" placeholder="{{ __('generic.choose') }}"
                                            :allowClear="false" :multiple="false" wire:model.defer="proposal.thirdparty_id" wire:key='thirdparty_id' class="flex-grow lg:w-4/12 w-full"></x-select>
                                    </div>
                                    @if( $proposal->thirdparty)
                                    <div class="flex flex-wrap w-full pl-2">
                                        <div class="flex lg:flex-nowrap flex-wrap w-full">
                                            <span class="flex mr-2 font-bold">{{ __('generic.vat') }}:</span> <span class="">{{ $proposal->thirdparty->vat }}</span>
                                        </div>
                                        <div class="flex lg:flex-nowrap flex-wrap w-full">
                                            <span class="flex mr-2 font-bold">{{ __('generic.address') }}:</span> <span class="">{{ $proposal->thirdparty->address }}</span>
                                        </div>
                                        <div class="flex lg:flex-nowrap flex-wrap w-full">
                                            <span class="flex w-full">{{ $proposal->thirdparty->town }}, {{ $proposal->thirdparty->zip }} - {{ $proposal->thirdparty->province }}</span>
                                        </div>
                                        <div class="flex lg:flex-nowrap flex-wrap w-full">
                                            <span class="flex mr-2 font-bold">{{ __('generic.email') }}:</span> <span class="">{{ $proposal->thirdparty->email }}</span>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <div class="flex lg:flex-nowrap flex-wrap w-full">
                                <x-input label="{{ __('generic.concept') }}" skin="tinymce" classElement="flex-grow w-full" data-height="350" wire:model.defer="line.description"></x-input>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Delete proposal Modal --}}
    <x-modal x-data="{ open: false }" @deletemodal.window="open=event.detail.open;" maxWidth="max-w-lg" :btnCancel="true" :diposable="true">
        <x-slot name="title">
            {{ __('sales.delete_proposal') }}
        </x-slot>
        <x-slot name="content">
            {{ __('generic.sure') }}
        </x-slot>
        <x-slot name="buttons">
            <x-button @click="$wire.confirmDelete(true)" :hideText="false" icon="accept">
                {{ __('generic.button_accept') }}
            </x-button>
        </x-slot>
    </x-modal>
    {{-- Create budget Modal --}}
    <x-modal x-data="{ open: false }" @createbudgetmodal.window="open=event.detail.open;" maxWidth="max-w-lg" :btnCancel="true" :diposable="true">
        <x-slot name="title">
            {{ __('sales.create_budget') }}
        </x-slot>
        <x-slot name="content">
            {{ __('generic.sure') }}
        </x-slot>
        <x-slot name="buttons">
            <x-button @click="$wire.confirmCreateBudget(true)" :hideText="false" icon="accept">
                {{ __('generic.button_accept') }}
            </x-button>
        </x-slot>
    </x-modal>
    {{-- Send proposal Modal --}}
    <x-modal x-data="{ open: false }" @sendmodal.window="open=event.detail.open;" maxWidth="max-w-xl" :btnCancel="true" :diposable="true">
        <x-slot name="title">
            {{ trans_choice('sales.send_proposals',1) }}
        </x-slot>
        <x-slot name="content">
            <div class="flex lg:flex-nowrap flex-wrap w-full">
                <x-input label="{{ __('generic.email') }}" skin="input_element" :edit="true" classElement="flex-grow lg:w-4/12 w-full" wire:model.defer="email" ></x-input>
            </div>
            <div class="flex lg:flex-nowrap flex-wrap w-full">
                <x-input label="{{ __('sales.email_text') }}" skin="tinymce" classElement="flex-grow w-full" data-height="250" wire:model.defer="email_text"></x-input>
            </div>
        </x-slot>
        <x-slot name="buttons">
            <x-button wire:click="sendPDF" :hideText="false" icon="send">
                {{ __('generic.button_send') }}
            </x-button>
        </x-slot>
    </x-modal>
    @section('js-scripts')
    <script src="/build/tinymce/tinymce.min.js"></script>
    @endsection
</x-app.document>
