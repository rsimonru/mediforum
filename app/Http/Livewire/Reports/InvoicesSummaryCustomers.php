<?php

namespace App\Http\Livewire\Reports;

use App\Exports\InvoicesByCustomersExport;
use App\Models\Project;
use App\Models\SalesInvoice;
use Livewire\Component;
use App\Traits\WithSorting;
use Livewire\WithPagination;

class InvoicesSummaryCustomers extends Component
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
        $export = new InvoicesByCustomersExport($this->filters);
        $invoices = SalesInvoice::emtGetSummaryByCustomers(0, [$this->sortBy => $this->sortDirection], $this->filters);
        $projects = Project::emtGetSummaryByCustomers(0, [], $this->filters);
        $sumary = SalesInvoice::emtGetSummary($this->filters);
        foreach ($invoices as $invoice) {
            $invoices[$invoice->id]->total_months = $projects[$invoice->id]->total_months;
            $invoices[$invoice->id]->percent = $invoice->total_line/$sumary->total_line*100;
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
            'company_id' => session('company')->id,
            'search' => $this->search,
            'fiscal_year' => $this->working_fiscal_year,
        ];
        $invoices = SalesInvoice::emtGetSummaryByCustomers(0, [$this->sortBy => $this->sortDirection], $this->filters);
        $sumary = SalesInvoice::emtGetSummary($this->filters);
        $projects_summary = Project::emtGetSummary($this->filters);
        $projects = Project::emtGetSummaryByCustomers(0, [], $this->filters);

        return view('livewire.reports.invoices_summary_customers', [
            'invoices' => $invoices,
            'sumary' => $sumary,
            'projects' => $projects,
            'projects_summary' => $projects_summary,
        ]);
    }
}
