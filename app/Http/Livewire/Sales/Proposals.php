<?php

namespace App\Http\Livewire\Sales;

use App\Exports\ProposalsExport;
use App\Models\Proposal;
use Livewire\Component;
use App\Traits\WithSorting;
use Livewire\WithPagination;

class Proposals extends Component
{
    use WithPagination;
    use WithSorting;

    public $search;
    public $selected;
    public $filters;
    public $filter_states;
    public $filter_date;
    public $working_fiscal_year;

    public function mount()
    {
        $this->sortBy = 'number';
        $this->sortDirection = 'desc';
        $this->filter_date = [
            0 => null,
            1 => null,
            2 => null,
        ];
        $this->working_fiscal_year = session('working_year');
    }

    public function deleteFilter()
    {
        $this->filter_date = [
            0 => [],
            1 => null,
            2 => null,
        ];
        $this->filter_states = [];
        // $this->reset(['filter_states', 'filter_date']);
        $this->resetPage();
    }

    public function filterProposals()
    {
        $this->resetPage();
        $this->dispatchBrowserEvent('filtermodal', ['open' => false]);
    }

    public function excelExport() {
        $export = new ProposalsExport($this->filters);
        return $export->download();
    }
    public function updated($name, $value)
    {
        if ($name == 'working_fiscal_year') {
            session(['working_year' => $value]);
        }
    }

    public function render()
    {
        $this->filters=[
            'company_id' => session('company')->id,
            'search' => $this->search,
            'states_ids' => $this->filter_states,
            'date' => !empty($this->filter_date[0]) ? $this->filter_date : [],
            'fiscal_year' => $this->working_fiscal_year,
        ];
        $proposals = Proposal::emtGet(0, 0, [$this->sortBy => $this->sortDirection], $this->filters, ['thirdparty', 'state']);
        $sumary = Proposal::emtGetSummary($this->filters);

        return view('livewire.sales.proposals', [
            'proposals' => $proposals,
            'sumary' => $sumary,
        ]);
    }
}
