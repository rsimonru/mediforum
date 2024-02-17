<?php

namespace App\Http\Livewire\Reports;

use App\Exports\InvoicesByCompaniesExport;
use App\Models\Objective;
use App\Models\Project;
use App\Models\SalesInvoice;
use Livewire\Component;
use App\Traits\WithSorting;
use Livewire\WithPagination;

class InvoicesSummaryCompanies extends Component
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
        $export = new InvoicesByCompaniesExport($this->filters);
        $invoices = SalesInvoice::emtGetSummaryByCompanies(0, [$this->sortBy => $this->sortDirection], $this->filters);
        $projects = Project::emtGetSummaryByCompanies(0, [], $this->filters);
        foreach ($invoices as $invoice) {
            $invoices[$invoice->id]->total_months = $projects[$invoice->id]->total_months;
        }
        return $export->download($invoices);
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
            'legal_form' => $this->search,
            'fiscal_year' => $this->working_fiscal_year,
        ];
        $invoices = SalesInvoice::emtGetSummaryByCompanies(0, [$this->sortBy => $this->sortDirection], $this->filters);
        $sumary = SalesInvoice::emtGetSummary($this->filters);
        $objectives = Objective::emtGet(0, -1, [], $this->filters)->keyBy('company_id');
        $objectives_summary = Objective::emtGetSummary($this->filters);
        $projects_summary = Project::emtGetSummary($this->filters);
        $projects = Project::emtGetSummaryByCompanies(0, [], $this->filters);

        // dd($objectives);

        return view('livewire.reports.invoices_summary_companies', [
            'invoices' => $invoices,
            'sumary' => $sumary,
            'objectives' => $objectives,
            'objectives_summary' => $objectives_summary,
            'projects_summary' => $projects_summary,
            'projects' => $projects,
        ]);
    }
}
