<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use App\Traits\WithSorting;
use Livewire\WithPagination;
use App\Models\Permission;
use App\Exports\PermissionsExport;

class Permissions extends Component
{
    use WithPagination;
    use WithSorting;

    public $search;
    public $filters;

    public function mount()
    {
        $this->sortBy = 'description->'.app()->getLocale();
        $this->sortDirection = 'asc';
    }

    public function excelExport()
    {
        $export = new PermissionsExport($this->filters);
        return $export->download();
    }

    public function render()
    {
        $this->filters = [
            'description' => $this->search,
            'class' => 'permission',
        ];
        $permissions = Permission::emtGet(0, 20, [$this->sortBy => $this->sortDirection], $this->filters, ['users','groups']);

        return view('livewire.admin.permissions', [
            'permissions' => $permissions,
        ]);
    }
}
