<?php

namespace App\Http\Livewire\Sales;

use App\Models\Project;
use App\Models\Thirdparty;
use Livewire\Component;
use App\Traits\WithSorting;
use Livewire\WithPagination;

class Service extends Component
{
    use WithPagination;
    use WithSorting;

    public $project_id;
    public $project;
    public $thirdparty_id;
    public $thirdparty;

    protected function rules()
    {
        return [
            'thirdparty_id' => 'required',
            'project.fiscal_year' => 'required',
            'project.name' => 'required',
            'project.bank_account_id' => 'nullable',
            'project.reference' => '',
            'project.reference_required' => '',
            'project.description' => '',
            'project.month_values.*.ref' => '',
            'project.month_values.*.amount' => '',
        ];
    }
    protected function validationAttributes()
    {
        return [
            'thirdparty_id' => trans_choice('sales.customers', 1),
            'project.bank_account_id' => __('sales.bank_account'),
        ];
    }
    public function mount($id=0)
    {
        $this->project_id = $id;
        if ($this->project_id) {
            $this->project = Project::emtGet($this->project_id, -1, [], [], ['company', 'thirdparty', 'sales_invoices_products']);
            $this->thirdparty_id = $this->project->thirdparty->id;
        } else {
            $this->project = new Project();
            $this->thirdparty_id = null;
            $this->project->fiscal_year = session('working_year');
            $this->project->company_id = session('company')->id;
            $this->project->month_values = [
                "1" => ['ref'=> '', 'amount' => 0], "2" => ['ref'=> '', 'amount' => 0], "3" => ['ref'=> '', 'amount' => 0], "4" => ['ref'=> '', 'amount' => 0],
                "5" => ['ref'=> '', 'amount' => 0], "6" => ['ref'=> '', 'amount' => 0], "7" => ['ref'=> '', 'amount' => 0], "8" => ['ref'=> '', 'amount' => 0],
                "9" => ['ref'=> '', 'amount' => 0], "10" => ['ref'=> '', 'amount' => 0], "11" => ['ref'=> '', 'amount' => 0], "12" => ['ref'=> '', 'amount' => 0],
            ];
        }
    }
    public function confirmDelete($state)
    {
        if ($state==true) {
            $this->project->delete();
            return redirect()->to(emt_signedRoute('sales.services'));
        } else {
            $this->dispatchBrowserEvent('deletemodal', ['open' => false]);
        }
    }
    public function saveProject()
    {
        $this->validate();
        if (empty($this->project_id)) {
            $this->project->company_id = session('company')->id;
        }
        $this->project->thirdparty_id = $this->thirdparty_id;
        $this->project->bank_account_id = empty($this->project->bank_account_id) ? null : $this->project->bank_account_id;

        $this->project->month_values = array_combine(["1","2","3","4","5","6","7","8","9","10","11","12"], array_values($this->project->month_values));
        $this->project->reference_required = ($this->project->reference_required) ? true : false;

        $this->project->save();

        if (empty($this->project_id)) {
            return redirect()->to(emt_signedRoute('sales.services.id', ['id' => $this->project->id]));
        }
        $this->dispatchBrowserEvent('notify', ['content' => __('generic.data_saved_success'), 'type' => 'success']);
    }
    public function render()
    {
        // if (empty($this->project_id)) {
        //     $this->project->company_id = session('company')->id;
        //     $this->project->fiscal_year = today()->year;
        // }
        // dd($this->project);
        $this->thirdparty = ($this->thirdparty_id) ? Thirdparty::emtGet($this->thirdparty_id) : new Thirdparty();
        return view('livewire.sales.service', [

        ]);
    }
}
