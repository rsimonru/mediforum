<?php

namespace App\Http\Livewire\Admin;

use App\Models\Company;
use Livewire\Component;
use App\Traits\WithSorting;
use Livewire\WithPagination;
use App\Exports\CompaniesExport
;

class Companies extends Component
{
    use WithPagination;
    use WithSorting;

    public $search;
    public $filters;

    public function mount()
    {
        $this->sortBy = 'name';
        $this->sortDirection = 'asc';
    }

    public function excelExport()
    {
        $export = new CompaniesExport($this->filters);
        return $export->download();
    }

    public function render()
    {
        $this->filters = [
            'name' => $this->search,
        ];
        $companies = Company::emtGet(0, 20, [$this->sortBy => $this->sortDirection], $this->filters);

        return view('livewire.admin.companies', [
            'companies' => $companies,
        ]);
    }
}
