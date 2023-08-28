<?php

namespace App\Http\Livewire\Sales;

use App\Exports\ProjectsExport;
use App\Models\Project;
use Livewire\Component;
use App\Traits\WithSorting;
use Livewire\WithPagination;

class Services extends Component
{
    use WithPagination;
    use WithSorting;

    public $search;
    public $selected;
    public $filters;
    public $filter_date;
    public $working_fiscal_year;
    public $filter_thirdparties;

    public function mount()
    {
        $this->sortBy = 'id';
        $this->sortDirection = 'desc';
        $this->filter_date = [
            0 => null,
            1 => null,
            2 => null,
        ];
        $this->selected = [];
        $this->working_fiscal_year = session('working_year');
    }

    public function deleteFilter()
    {
        $this->filter_date = [
            0 => [],
            1 => null,
            2 => null,
        ];
        $this->reset(['filter_thirdparties']);
        $this->resetPage();
    }

    public function filterProjects()
    {
        $this->resetPage();
        $this->dispatchBrowserEvent('filtermodal', ['open' => false]);
    }

    public function excelExport() {
        $export = new ProjectsExport($this->filters);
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
            'date' => !empty($this->filter_date[0]) ? $this->filter_date : [],
            'fiscal_year' => $this->working_fiscal_year,
            'thirdparties_ids' => $this->filter_thirdparties,
        ];
        $services = Project::emtGet(0, 0, [$this->sortBy => $this->sortDirection], $this->filters, ['thirdparty']);

        return view('livewire.sales.services', [
            'services' => $services,
        ]);
    }
}
