<?php

namespace App\Http\Livewire\Staff;

use App\Exports\EmployeesExport;
use App\Models\Employee;
use App\Models\EmployeesDepartment;
use App\Models\EmployeesPayroll;
use Livewire\Component;
use App\Traits\WithSorting;
use Illuminate\Support\Arr;
use Livewire\WithPagination;

class Employees extends Component
{
    use WithPagination;
    use WithSorting;

    public $search;
    public $selected;
    public $filters;
    public $working_fiscal_year;
    public $department_name;
    public $department_id;
    public $target_year;

    public function mount()
    {
        $this->sortBy = 'name';
        $this->sortDirection = 'asc';
        $this->working_fiscal_year = session('working_year');
        $this->selected = [];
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
        $export = new EmployeesExport($this->filters);
        return $export->download();
    }
    public function updated($name, $value)
    {
        if ($name == 'working_fiscal_year') {
            session(['working_year' => $value]);
        }
    }
    public function editDepartment($id, $name)
    {
        $this->department_id = $id;
        $this->department_name = $name;
    }
    public function cleanDepartment()
    {
        $this->department_id = null;
        $this->department_name = null;
    }
    public function saveDepartment()
    {
        $department = $this->department_id ? EmployeesDepartment::emtGet($this->department_id) : null;
        if ($department) {
            $department->name = $this->department_name;
            $department->save();
        } else {
            $department = new EmployeesDepartment();
            $department->name = $this->department_name;
            $department->save();
        }
    }
    public function copyPayrolls()
    {
        $this->selected = Arr::where($this->selected, function($value, $key) {
            return $value;
        });
        if (empty($this->target_year)) {
            $this->dispatchBrowserEvent('notify', ['content' => __('staff.no_date_selected'), 'type' => 'error']);
        } elseif ($this->target_year == $this->working_fiscal_year) {
            $this->dispatchBrowserEvent('notify', ['content' => __('staff.same_year_selected'), 'type' => 'error']);
        } else {
            if (length($this->selected) > 0) {
                $target_year_employees = EmployeesPayroll::select('employee_id')->distinct()->where('fiscal_year', $this->target_year)->get()->pluck('employee_id')->all();
                $copy_employees = array_filter(array_keys($this->selected), function ($value) use ($target_year_employees) {
                    return in_array($value, $target_year_employees) ? false : true;
                });
                $source_employees = Employee::whereIn('id', $copy_employees)->with('employees_payrolls')->get();
                foreach ($source_employees as $source_employee) {
                    $payrolls = $source_employee->employees_payrolls->where('fiscal_year', $this->working_fiscal_year);
                    foreach ($payrolls as $source_payroll) {
                        $payroll = $source_payroll->replicate();
                        $payroll->fiscal_year = $this->target_year;
                        $payroll->save();
                    }
                }
                $this->selected=[];
                $this->dispatchBrowserEvent('notify', ['content' => __('generic.data_saved_success'), 'type' => 'success']);
            } else {
                $this->dispatchBrowserEvent('notify', ['content' => __('staff.no_employees_selected'), 'type' => 'error']);
            }
        }
        $this->dispatchBrowserEvent('copypayrollsmodal', ['open' => false]);
    }
    public function render()
    {
        $this->filters=[
            'search' => $this->search,
            'fiscal_year' => session('working_year'),
        ];
        $employees = Employee::emtGet(0, 0, [$this->sortBy => $this->sortDirection], $this->filters);
        $sumary = Employee::emtGetSummary($this->filters);
        $departments = EmployeesDepartment::emtGet(0, -1, ['name->'.app()->getLocale() => 'asc']);

        return view('livewire.staff.employees', [
            'employees' => $employees,
            'sumary' => $sumary,
            'departments' => $departments,
        ]);
    }
}
