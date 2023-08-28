<?php

namespace App\Http\Livewire\Thirdparties;

use App\Exports\ThirdpartiesExport;
use App\Models\Thirdparty;
use Livewire\Component;
use App\Traits\WithSorting;
use Livewire\WithPagination;

class Thirdparties extends Component
{
    use WithPagination;
    use WithSorting;

    public $search;
    public $selected;
    public $filter_is_customer;
    public $filter_is_supplier;
    public $filters;

    public function mount()
    {
        $this->sortBy = 'legal_form';
        $this->sortDirection = 'asc';
    }

    public function deleteFilter()
    {
        $this->resetPage();
    }

    public function filterUsers()
    {
        $this->resetPage();
        $this->dispatchBrowserEvent('filtermodal', ['open' => false]);
    }

    public function excelExport() {
        $export = new ThirdpartiesExport($this->filters);
        return $export->download();
    }

    public function render()
    {
        $this->filters=[
            'search' => $this->search,
            'is_customer' => $this->filter_is_customer,
            'is_supplier' => $this->filter_is_supplier,
        ];
        $thirdparties = Thirdparty::emtGet(0, 0, [$this->sortBy => $this->sortDirection], $this->filters);

        return view('livewire.thirdparties.thirdparties', [
            'thirdparties' => $thirdparties,
        ]);
    }
}
