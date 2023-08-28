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
            'project.name' => '',
            'project.reference' => '',
            'project.description' => '',
            'project.month_values.*' => '',
        ];
    }
    protected function validationAttributes()
    {
        return [
            'thirdparty_id' => trans_choice('sales.customers', 1),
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
                1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0, 6 => 0,
                7 => 0, 8 => 0, 9 => 0, 10 => 0, 11 => 0, 12 => 0,
            ];
        }
    }
    public function saveProject()
    {
        $this->validate();
        if (empty($this->project_id)) {
            $this->project->company_id = session('company')->id;
        }
        $this->project->thirdparty_id = $this->thirdparty_id;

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
