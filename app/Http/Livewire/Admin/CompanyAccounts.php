<?php

namespace App\Http\Livewire\Admin;

use App\Exports\BanksAccountsExport;
use App\Models\BanksAccount;
use App\Traits\WithSorting;
use Livewire\WithPagination;
use Livewire\Component;

class CompanyAccounts extends Component
{
    use WithPagination;
    use WithSorting;

    public $filters;
    public $search_account;
    public $account_to_edit;
    public $account_to_delete;
    public $company_id;

    protected $listeners = ['setAccount'];

    protected function rules()
    {
        return [
            'account_to_edit.name' => 'required|min:4',
            'account_to_edit.bank' => 'required|min:2',
            'account_to_edit.address' => 'required|min:4',
            'account_to_edit.iban' => 'required|iban',
            'account_to_edit.active' => '',
            'account_to_edit.default' => '',
        ];
    }

    public function mount($company_id)
    {
        $this->sortBy = 'banks_accounts.name';
        $this->sortDirection = 'asc';
        $this->company_id = $company_id;
    }

    public function setAccount($id)
    {
        if ($id > 0) {
            $this->account_to_edit = BanksAccount::emtGet($id);
        } else {
            $this->account_to_edit = new BanksAccount();
        }
        $this->dispatchBrowserEvent('editaccountmodal', ['open' => true]);
    }
    public function saveAccount()
    {
        $this->validate();
        $this->account_to_edit->active = ($this->account_to_edit->active == null) ? 0:$this->account_to_edit->active;
        $this->account_to_edit->default = ($this->account_to_edit->default == null) ? 0:$this->account_to_edit->default;
        $this->account_to_edit->company_id = $this->company_id;
        $this->account_to_edit->save();
        $this->dispatchBrowserEvent('editaccountmodal', ['open' => false]);
    }
    public function deleteBAccount($id)
    {
        $this->account_to_delete = BanksAccount::emtGet($id);
        $this->dispatchBrowserEvent('deletemodal', ['open' => true]);
    }
    public function confirmDelete($state)
    {
        if ($state==true) {
            $this->account_to_delete->delete();
        }
        $this->dispatchBrowserEvent('deletemodal', ['open' => false]);
    }
    public function excelExport()
    {
        $export = new BanksAccountsExport($this->filters);
        return $export->download();
    }

    public function render()
    {
        $this->filters = [
            'company_id' => $this->company_id,
            'name' => $this->search_account,
        ];
        $accounts = BanksAccount::emtGet(0, 10, [$this->sortBy => $this->sortDirection], $this->filters);

        return view('livewire.admin.company_accounts',[
            'accounts' => $accounts,
        ]);
    }
}
