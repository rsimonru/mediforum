<?php

namespace App\Http\Livewire\Admin;

use App\Models\Role;
use Livewire\Component;
use App\Traits\WithSorting;
use Livewire\WithPagination;
use App\Exports\RolesExport;

class Groups extends Component
{
    use WithPagination;
    use WithSorting;

    public $search;
    public $filter_levels;
    public $filters;

    public function mount()
    {
        $this->sortBy = 'roles.description->'.app()->getLocale();
        $this->sortDirection = 'asc';
    }

    public function deleteFilter()
    {
        $this->reset(['filter_levels']);
        $this->resetPage();
    }
    public function filterGroups()
    {
        $this->resetPage();
        $this->dispatchBrowserEvent('filtermodal', ['open' => false]);
    }

    public function excelExport() {
        $export = new RolesExport($this->filters);
        return $export->download();
    }

    public function render()
    {
        $this->filters = [
            'level' => ($this->filter_levels) ? $this->filter_levels : session('user_level'),
            'description' => $this->search,
        ];
        $groups = Role::emtGet(0, 20, [$this->sortBy => $this->sortDirection],$this->filters);

        return view('livewire.admin.groups', [
            'groups' => $groups,
        ]);
    }
}
