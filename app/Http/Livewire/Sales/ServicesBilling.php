<?php

namespace App\Http\Livewire\Sales;

use App\Exports\ProjectsExport;
use App\Models\Objective;
use App\Models\Project;
use App\Models\SalesInvoice;
use App\Models\SalesInvoicesProduct;
use App\Models\Thirdparty;
use Livewire\Component;
use App\Traits\WithSorting;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Livewire\WithPagination;

class ServicesBilling extends Component
{
    use WithPagination;
    use WithSorting;

    public $search;
    public $selected;
    public $filters;
    public $filter_date;
    public $working_fiscal_year;
    public $filter_thirdparties;
    public $month;
    public $state;
    public $references;
    public $objectives;
    public $objective_amount;
    public $objective_company_id;

    public function mount()
    {
        $this->sortBy = 't.legal_form';
        $this->sortDirection = 'asc';
        $this->filter_date = [
            0 => null,
            1 => null,
            2 => null,
        ];
        $this->selected = [];
        $this->working_fiscal_year = session('working_year');
        $this->month = 1;
        $this->state = 'Pf';
    }
    protected function rules()
    {
        return [
            'references.*' => '',
            'objective_company_id' => '',
            'objective_amount' => '',
        ];
    }

    public function deleteFilter()
    {
        $this->filter_date = [
            0 => [],
            1 => null,
            2 => null,
        ];
        $this->reset(['filter_thirdparties']);
        $this->resetPage();
    }

    public function filterProjects()
    {
        $this->resetPage();
        $this->dispatchBrowserEvent('filtermodal', ['open' => false]);
    }

    public function billingModal($state, $month)
    {
        $this->selected = [];
        $this->month = $month;
        $this->state = $state;
        $services = Project::emtGet(0, -1, [$this->sortBy => $this->sortDirection], $this->filters, ['thirdparty','sales_invoices_products.sales_invoice']);
        foreach($services as $service) {
            $this->references[$service->id] = !empty($service->month_values[$month]['ref']) ? $service->month_values[$month]['ref'] : $service->reference;
        }
        $this->dispatchBrowserEvent('billingmodal', ['open' => true]);
    }
    public function doBilling()
    {
        $this->selected = Arr::where($this->selected, function($value, $key) {
            return $value;
        });

        if (length($this->selected) > 0) {
            $services = Project::emtGet(0, -1, [$this->sortBy => $this->sortDirection], ['project_ids' => array_keys($this->selected)], ['thirdparty']);
            foreach ($services as $service) {
                if (empty($this->references[$service->id]) && $service->reference_required) {
                    $this->dispatchBrowserEvent('notify', ['content' => __('sales.service_without_reference',['service' => $service->name]), 'type' => 'error']);
                    return false;
                }
            }
            foreach ($services as $service) {
                $thirdparty = $service->thirdparty;

                $invoice = new SalesInvoice();
                $invoice->state_id = config('constants.states.pending');
                $invoice->reference = $this->references[$service->id];
                $invoice->thirdparty_id = $thirdparty->id;
                $invoice->vat = $thirdparty->vat;
                $invoice->recipient = $thirdparty->contact;
                $invoice->legal_form = $thirdparty->legal_form;
                $invoice->address = $thirdparty->address;
                $invoice->town = $thirdparty->town;
                $invoice->province = $thirdparty->province;
                $invoice->zip = $thirdparty->zip;
                $invoice->phone = $thirdparty->phone;
                $invoice->email = $thirdparty->invoice_email;
                $invoice->bank_account_id = $service->bank_account_id ? $service->bank_account_id : (session('company')->banks_account->id ?? null);
                $invoice->save();

                $line = new SalesInvoicesProduct();
                $line->sinvoice_id = $invoice->id;
                $line->month = $this->month;
                $line->project_id = $service->id;
                $line->description = $service->name.' - '.config('constants.months.'.$this->month);
                $line->units = 1;
                $line->discount_type = 'P';
                $line->base_unit = $service->month_values[$this->month]['amount'];
                $line->base_result = $line->base_unit;
                $line->base_line = $line->units * $line->base_result;
                $line->tax_type = 0.21;
                $line->tax_unit = $line->base_result * $line->tax_type;
                $line->tax_line = $line->units * $line->tax_unit;
                $line->total_line = $line->base_line + $line->tax_line;
                $line->save();

                if ($service->reference_required && $this->references[$service->id] != $service->month_values[$this->month]['ref'] && $this->references[$service->id] != $service->reference) {
                    $month_values = $service->month_values;
                    $month_values[$this->month]['ref'] = $this->references[$service->id];
                    $service->month_values = $month_values;
                    $service->save();
                }
            }
            $this->dispatchBrowserEvent('notify', ['content' => trans_choice('sales.generated_invoices',length($this->selected),['invoices' => length($this->selected)]), 'type' => 'info']);
            $this->dispatchBrowserEvent('billingmodal', ['open' => false]);
        } else {
            $this->dispatchBrowserEvent('notify', ['content' => __('sales.no_services_selected'), 'type' => 'info']);
        }
    }
    public function editObjective($company_id, $amount)
    {
        $this->objective_company_id = $company_id;
        $this->objective_amount = $amount;
    }
    public function saveObjective()
    {
        $objectives = Objective::emtGet(0, -1, [], ['fiscal_year' => $this->working_fiscal_year, 'company_id' => $this->objective_company_id]);
        if (length($objectives)>0) {
            $objective = $objectives->first();
            $objective->amount = $this->objective_amount;
            $objective->save();
        } else {
            $objective = new Objective();
            $objective->amount = $this->objective_amount;
            $objective->fiscal_year =  $this->working_fiscal_year;
            $objective->company_id = $this->objective_company_id;
            $objective->save();
        }
    }

    public function excelExport() {
        $export = new ProjectsExport($this->filters);
        return $export->download();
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
            'date' => !empty($this->filter_date[0]) ? $this->filter_date : [],
            'fiscal_year' => $this->working_fiscal_year,
            'thirdparties_ids' => $this->filter_thirdparties,
        ];
        $services = Project::emtGet(0, -1, [$this->sortBy => $this->sortDirection], $this->filters, ['thirdparty','sales_invoices_products.sales_invoice']);
        $grand_total_invoiced = 0;
        for($i = 1; $i<=12; $i++) {
            $total_months[$i] = 0;
            $total_invoiced[$i] = 0;
        }
        foreach($services as $service) {
            $sales_invoices_products = $service->sales_invoices_products->keyBy('month');
            for($i = 1; $i<=12; $i++) {
                $total_months[$i] += (is_numeric($service->month_values[$i]['amount'])) ? $service->month_values[$i]['amount'] : 0;
                $total_invoiced[$i] += isset($sales_invoices_products[$i]) ? $sales_invoices_products[$i]->base_line : 0;
                $grand_total_invoiced += isset($sales_invoices_products[$i]) ? $sales_invoices_products[$i]->base_line : 0;
            }
        }

        $this->objectives = Objective::emtGet(0, -1, [], ['fiscal_year' => $this->working_fiscal_year])->keyBy('company_id');

        return view('livewire.sales.services-billing', [
            'services' => $services,
            'total_months' => $total_months,
            'total_invoiced' => $total_invoiced,
            'grand_total_invoiced' => $grand_total_invoiced,
        ]);
    }
}
