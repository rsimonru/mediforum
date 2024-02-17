<?php

namespace App\Http\Livewire\Reports;

use App\Exports\ExpensesByCompaniesExport;
use App\Models\Company;
use App\Models\Employee;
use App\Models\ExpensesBudget;
use Livewire\Component;
use App\Traits\WithSorting;
use Livewire\WithPagination;

class ExpensesSummaryCompanies extends Component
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

    // public function excelExport()
    // {
    //     $export = new ExpensesByCompaniesExport($this->filters);
    //     $expenses = ExpensesBudget::emtGetSummaryByCompanies(0, [$this->sortBy => $this->sortDirection], $this->filters);
    //     $payrolls = Employee::emtGetSummaryByCompanies(0, [], $this->filters);
    //     foreach ($invoices as $invoice) {
    //         $invoices[$invoice->id]->total_months = $projects[$invoice->id]->total_months;
    //     }
    //     return $export->download($invoices);
    // }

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

        // dd($objectives);

        return view('livewire.reports.expenses_summary_companies', [
            'companies' => $companies,
            'expenses' => $expenses,
            'expenses_summary' => $expenses_summary,
            'payrolls' => $payrolls,
            'payrolls_summary' => $payrolls_summary,
        ]);
    }
}
