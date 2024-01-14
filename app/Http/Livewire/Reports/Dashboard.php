<?php

namespace App\Http\Livewire\Reports;

use App\Exports\SalesInvoicesExport;
use App\Models\SalesInvoice;

use Livewire\Component;
use App\Traits\WithSorting;

use Livewire\WithPagination;

class Dashboard extends Component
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
        $customers = SalesInvoice::emtGetSummaryByCustomers(0, [$this->sortBy => $this->sortDirection], $this->filters);
        $companies = SalesInvoice::emtGetSummaryByCompanies(0, [$this->sortBy => $this->sortDirection], $this->filters);
        $year_billing = SalesInvoice::emtGetSummaryByYearsCompanies();

        // dd($year_billing);

        $i = 0;
        $array = [];
        $array['Resto'] = 0;
        foreach ($customers as $key => $customer) {
            if ($i < 9) {
                $array[$customer->legal_form] = $customer->base_line*1;
            } else {
                $array['Resto'] += $customer->base_line;
            }
            $i++;
        }
        $customers = $array;

        $array = [];
        foreach ($companies as $key => $company) {
            $array[$company->legal_form] = $company->base_line*1;
        }
        $companies = $array;
        // dd($this->invoices);
        $series = [];
        $serie = [];
        $totals = [];
        $company = 0;
        $i = 0;
        foreach ($year_billing as $key => $billing) {
            $i++;
            if ($i == 1) $company = $billing->company_id;
            if ($company != $billing->company_id) {
                $series[$company] = $serie;
                $company = $billing->company_id;
                $serie = [];
            }
            $serie['name'] = $billing->legal_form;
            $serie['data'][] = ["x" => $billing->fiscal_year.'/12/01', "y" => $billing->base_line*1];

            $totals[$billing->fiscal_year] = isset($totals[$billing->fiscal_year]) ? $totals[$billing->fiscal_year]+$billing->base_line*1 : $billing->base_line*1;
        }
        $series[] = $serie;
        $serie = [];
        foreach($totals as $fiscal_year => $total) {
            $serie['name'] = 'Total';
            $serie['data'][] = ["x" => $fiscal_year.'/12/01', "y" => $total];
        }
        $series[] = $serie;
        // dd($series);
        $year_billing = $series;

        return view('livewire.reports.dashboard', [
            'customers' => $customers,
            'companies' => $companies,
            'year_billing' => $year_billing,
        ]);
    }
}
