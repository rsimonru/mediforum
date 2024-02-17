<?php

namespace App\Http\Livewire\Reports;

use App\Exports\ConsolidatedExport;
use App\Models\Company;
use App\Models\Employee;
use App\Models\ExpensesBudget;
use App\Models\Objective;
use App\Models\Project;
use App\Models\SalesInvoice;
use Livewire\Component;
use App\Traits\WithSorting;
use Livewire\WithPagination;

class Consolidated extends Component
{
    use WithPagination;
    use WithSorting;

    public $search;
    public $filters;
    public $working_fiscal_year;

    public function mount()
    {
        $this->sortBy = 'base_line';
        $this->sortDirection = 'desc';
        $this->working_fiscal_year = session('working_year');
    }

    public function excelExport() {
        $export = new ConsolidatedExport($this->filters);
        $companies = Company::emtGet(0, -1, ['legal_form' => 'asc']);
        $projects = Project::emtGetSummaryByCompanies(0, [], $this->filters);
        $expenses_summary = ExpensesBudget::emtGetSummaryByCompanies(0, [], $this->filters, false);
        $payrolls_summary = Employee::emtGetSummaryByCompanies(0, [], $this->filters, false);
        $objectives_summary = Objective::emtGet(0, -1, [], ['fiscal_year' => $this->working_fiscal_year])->keyBy('company_id');
        // dd($expenses_summary);
        foreach ($companies as $company) {
            $companies[$company->id]->total_objectives = $objectives_summary[$company->id]->amount ?? 0;
            $companies[$company->id]->total_projects = $projects[$company->id]->total_months ?? 0;
            $companies[$company->id]->total_payrolls = isset($payrolls_summary[$company->id]) ? ($payrolls_summary[$company->id]->salary+$payrolls_summary[$company->id]->social_security+$payrolls_summary[$company->id]->supplies) : 0;
            $companies[$company->id]->total_miscellaneous_expenses = $expenses_summary[$company->id]->base_line ?? 0;
        }
        return $export->download($companies);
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
            // 'company_id' => session('company')->id,
            'search' => $this->search,
            'fiscal_year' => $this->working_fiscal_year,
        ];
        $companies = Company::emtGet(0, -1, ['legal_form' => 'asc']);
        $expenses = ExpensesBudget::emtGetSummaryByCompanies(0, [$this->sortBy => $this->sortDirection], $this->filters, false);
        $expenses_summary = ExpensesBudget::emtGetSummary($this->filters, false);
        $payrolls = Employee::emtGetSummaryByCompanies(-1, [], $this->filters, false);
        $payrolls_summary = Employee::emtGetSummary($this->filters, false);
        $objectives = Objective::emtGet(0, -1, [], $this->filters)->keyBy('company_id');
        $objectives_summary = Objective::emtGetSummary($this->filters);
        $projects_summary = Project::emtGetSummary($this->filters);
        $projects = Project::emtGetSummaryByCompanies(0, [], $this->filters);

        // dd($objectives);

        return view('livewire.reports.consolidated', [
            'companies' => $companies,
            'expenses' => $expenses,
            'expenses_summary' => $expenses_summary,
            'payrolls' => $payrolls,
            'payrolls_summary' => $payrolls_summary,
            'objectives' => $objectives,
            'objectives_summary' => $objectives_summary,
            'projects' => $projects,
            'projects_summary' => $projects_summary,
        ]);
    }
}
