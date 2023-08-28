<?php

namespace App\Http\Livewire\Admin;

use App\Exports\UsersExport;
use App\Models\User;
use Livewire\Component;
use App\Traits\WithSorting;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;

class Users extends Component
{
    use WithPagination;
    use WithSorting;

    public $search;
    public $filter_active;
    public $filter_levels;
    public $filters;

    public function mount()
    {
        $this->sortBy = 'name';
        $this->sortDirection = 'asc';
    }

    public function deleteFilter()
    {
        $this->reset(['filter_active', 'filter_levels']);
        $this->resetPage();
    }

    public function loginAtUser($users_id)
    {
        session(['sa_user' => [auth()->user()->id, auth()->user()->name]]);
        auth()->loginUsingId($users_id);
        return redirect()->to('/');
    }

    public function filterUsers()
    {
        $this->resetPage();
        $this->dispatchBrowserEvent('filtermodal', ['open' => false]);
    }

    public function excelExport() {
        $export = new UsersExport($this->filters);
        return $export->download();
    }

    public function render()
    {
        $this->filters=[
            'level' => session('user_level'),
            'user' => $this->search,
            'active' => $this->filter_active,
            'levels' => $this->filter_levels,
        ];
        // dump($this->filters);
        $users = User::emtGet(0, 0, [$this->sortBy => $this->sortDirection], $this->filters);
        // dd($users);

        return view('livewire.admin.users', [
            'users' => $users,
        ]);
    }
}
