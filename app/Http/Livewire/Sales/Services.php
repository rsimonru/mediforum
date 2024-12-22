<?php

namespace App\Http\Livewire\Sales;

use App\Exports\ProjectsExport;
use App\Models\Project;
use Illuminate\Support\Arr;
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
    public $copy_fiscal_year;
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

    public function copyServices()
    {
        $this->selected = Arr::where($this->selected, function($value, $key) {
            return $value;
        });

        if (empty($this->copy_fiscal_year)) {
            $this->dispatchBrowserEvent('notify', ['content' => __('sales.no_fiscal_year_selected'), 'type' => 'info']);
            return;
        }

        if (length($this->selected) > 0) {
            $services = Project::emtGet(0, -1, [], ['project_ids' => array_keys($this->selected)]);
            $this->selected=[];
            foreach ($services as $service) {
                $newService = $service->replicate();
                unset($newService->legal_form);
                $newService->fiscal_year = $this->copy_fiscal_year;
                $newService->created_at = now();
                $newService->updated_at = now();
                $newService->save();
            }
            $this->dispatchBrowserEvent('notify', ['content' => __('sales.services_copied', ['year' => $this->copy_fiscal_year]), 'type' => 'info']);
        } else {
            $this->dispatchBrowserEvent('notify', ['content' => __('sales.no_services_selected'), 'type' => 'info']);
        }
        $this->dispatchBrowserEvent('copymodal', ['open' => false]);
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
