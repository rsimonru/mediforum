<?php

namespace App\Http\Livewire\Staff;

use App\Models\Employee as EmployeeModel;
use App\Models\EmployeesPayroll;
use Livewire\Component;
use App\Traits\WithSorting;
use Livewire\WithPagination;

class Employee extends Component
{
    use WithPagination;
    use WithSorting;

    public $employee_id;
    public $employee;
    public $active_tab;
    public $working_fiscal_year;
    public $employee_payrolls;
    public $payroll_year;

    protected function rules()
    {
        return [
            'employee.name' => 'required|min:4',
            'employee.surname' => 'nullable|min:4',
            'employee.vat' => 'nullable|spanish_tax_number',
            'employee.ss_number' => 'nullable|nss',
            'employee.email' => 'required|email:rfc,dns',
            'employee.start_date' => 'required',
            'employee.department_id' => 'required',
            'employee.end_date' => '',
            'employee.address' => '',
            'employee.town' => '',
            'employee.province' => '',
            'employee.zip' => '',
            'employee.phone' => '',
            'employee.observations' => '',
            'employee_payrolls.*.salary' => '',
            'employee_payrolls.*.social_security' => '',
            'employee_payrolls.*.supplies' => '',
        ];
    }
    public function mount($id=0)
    {
        $this->active_tab = 'payrolls';
        $this->employee_id = $id;
        $this->working_fiscal_year = session('working_year');
        if ($this->employee_id) {
            $this->employee = EmployeeModel::emtGet($this->employee_id,0,[],[]);
        } else {
            $this->employee = new EmployeeModel();
        }
        $this->assignPayrolls();
    }
    public function assignPayrolls()
    {
        $filters=[
            'company_id' => session('company')->id,
            'employee_id' => empty($this->employee_id) ? -1 : $this->employee_id,
            'fiscal_year' => $this->working_fiscal_year,
        ];
        $employee_payrolls = EmployeesPayroll::emtGet(0, -1, ['month' => 'asc'], $filters)->keyBy('month');
        for ($i=1; $i<=12; $i++) {
            if (isset($employee_payrolls[$i])) {
                $this->employee_payrolls[$i] = ['salary'=> $employee_payrolls[$i]->salary*1, 'social_security' => $employee_payrolls[$i]->social_security*1, 'supplies' => $employee_payrolls[$i]->supplies*1];
            } else {
                $this->employee_payrolls[$i] = ['salary'=> 0, 'social_security' => 0, 'supplies' => 0];
            }
        }
    }
    public function confirmDelete($state)
    {
        if ($state==true) {
            $this->employee->delete();
            return redirect()->to(emt_signedRoute('staff.employees'));
        } else {
            $this->dispatchBrowserEvent('deletemodal', ['open' => false]);
        }
    }
    public function confirmDeletePayrolls($state)
    {
        if ($state==true) {
            EmployeesPayroll::where('employee_id', $this->employee->id)->where('fiscal_year', $this->payroll_year)->delete();
        }
        $this->dispatchBrowserEvent('deletepayrollsmodal', ['open' => false]);
    }
    public function saveEmployee()
    {
        $this->validate();
        $this->employee->save();
        if (empty($this->employee_id)) {
            return redirect()->to(emt_signedRoute('staff.employees.id', ['id' => $this->employee->id]));
        } else {
            // Save payrolls
            $filters=[
                'company_id' => session('company')->id,
                'employee_id' => empty($this->employee_id) ? -1 : $this->employee_id,
                'fiscal_year' => $this->working_fiscal_year,
            ];
            $employee_payrolls = EmployeesPayroll::emtGet(0, -1, ['month' => 'asc'], $filters)->keyBy('month');
            for ($i=1; $i<=12; $i++) {
                if (!isset($employee_payrolls[$i])) {
                    $employee_payrolls[$i] = new EmployeesPayroll();
                    $employee_payrolls[$i]->employee_id = $this->employee_id;
                    $employee_payrolls[$i]->fiscal_year = $this->working_fiscal_year;
                    $employee_payrolls[$i]->month = $i;
                }
                $employee_payrolls[$i]->salary = $this->employee_payrolls[$i]['salary'];
                $employee_payrolls[$i]->social_security = $this->employee_payrolls[$i]['social_security'];
                $employee_payrolls[$i]->supplies = $this->employee_payrolls[$i]['supplies'];
                $employee_payrolls[$i]->save();
            }
        }
        $this->dispatchBrowserEvent('notify', ['content' => __('generic.data_saved_success'), 'type' => 'success']);
    }
    public function updated($name, $value)
    {
        if ($name == 'working_fiscal_year') {
            session(['working_year' => $value]);
            // $this->assignPayrolls();
            return redirect()->to(emt_signedRoute('staff.employees.id', ['id' => $this->employee->id]));
        }
    }
    public function render()
    {
        $filters=[
            'company_id' => session('company')->id,
            'employee_id' => empty($this->employee_id) ? -1 : $this->employee_id,
        ];
        $payrolls_summaries = EmployeesPayroll::emtGetSummaryByYears(-1, ['fiscal_year' => 'desc'], $filters);
        return view('livewire.staff.employee', [
            'payrolls_summaries' => $payrolls_summaries,
        ]);
    }
}
