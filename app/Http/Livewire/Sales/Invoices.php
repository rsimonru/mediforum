<?php

namespace App\Http\Livewire\Sales;

use App\Classes\PdfInvoice;
use App\Exports\SalesInvoicesExport;
use App\Models\SalesInvoice;
use App\Notifications\SendInvoice;
use App\Rules\Emails;
use Livewire\Component;
use App\Traits\WithSorting;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;
use Livewire\WithPagination;

class Invoices extends Component
{
    use WithPagination;
    use WithSorting;

    public $search;
    public $selected;
    public $filters;
    public $filter_states;
    public $filter_date;
    public $filter_assigned_to;
    public $filter_amount;
    public $working_fiscal_year;
    public $filter_thirdparties;
    public $paid_date;
    public $sent_date;
    public $email_bcc;
    public $empty_email_invoices;
    public $email_invoices;
    public $send_copy;
    public $email_text;
    public $assigned_to;
    public $verifactu_pending;

    public function mount()
    {
        $this->sortBy = 'number';
        $this->sortDirection = 'desc';
        $this->filter_date = [
            0 => null,
            1 => null,
            2 => null,
        ];
        $this->filter_amount = [null, null];
        $this->selected = [];
        $this->working_fiscal_year = session('working_year');
        $this->email_bcc = auth()->user()->email;
    }
    public function deleteFilter()
    {
        $this->filter_date = [
            0 => null,
            1 => null,
            2 => null,
        ];
        $this->filter_states = [];
        $this->filter_assigned_to = [];
        $this->filter_amount = [null, null];
        $this->reset(['filter_thirdparties']);
        $this->resetPage();
        $this->dispatchBrowserEvent('updatenumericvalue');
    }
    public function filterInvoices()
    {
        $this->resetPage();
        $this->dispatchBrowserEvent('filtermodal', ['open' => false]);
    }
    public function excelExport()
    {
        $export = new SalesInvoicesExport($this->filters);
        return $export->download();
    }
    public function generatePDF()
    {
        ini_set('max_execution_time', 120);
        $this->selected = Arr::where($this->selected, function($value, $key) {
            return $value;
        });

        if (length($this->selected) > 0) {
            $invoices = SalesInvoice::emtGet(0, -1, [], ['sinvoice_ids' => array_keys($this->selected)], ['sales_invoices_products', 'company', 'banks_account']);
            $this->selected=[];
            if (length($invoices) > 1) {
                $vcRutaFic = sys_get_temp_dir().'/';
                $zip = new \ZipArchive();
                $zipname = 'facturas.zip';
                $zipurl = $vcRutaFic . $zipname;
                if ($zip->open($zipurl, \ZipArchive::CREATE) !== TRUE) {
                    exit("cannot open <$zipurl>\n");
                }

                foreach ($invoices as $invoice) {
                    $pdf = PdfInvoice::generatePDF($invoice);
                    $zip->addFromString('Factura-'.$invoice->number.'.pdf', $pdf);
                }
                $zip->close();
                $zip_content = file_get_contents($zipurl);
                unlink($zipurl);
                $this->dispatchBrowserEvent('buttondd', ['open' => false]);
                return response()->streamDownload(
                    fn () => print($zip_content),
                    'facturas.zip',
                    ['Content-Type' => 'application/zip']
                );
            } else {
                $invoice = $invoices->first();
                $pdf = PdfInvoice::generatePDF($invoice);
                $this->dispatchBrowserEvent('buttondd', ['open' => false]);
                return response()->streamDownload(
                    fn () => print($pdf),
                    'Factura-'.$invoice->number.'.pdf',
                    ['Content-Type' => 'application/pdf']
                );
            }

        } else {
            $this->dispatchBrowserEvent('notify', ['content' => __('sales.no_invoices_selected'), 'type' => 'info']);
        }
    }
    public function markPaidInvoices()
    {
        $this->selected = Arr::where($this->selected, function($value, $key) {
            return $value;
        });
        if (length($this->selected) > 0) {
            if ($this->paid_date) {
                $paid_invoices = SalesInvoice::emtGet(0, -1, [], ['sinvoice_ids' => array_keys($this->selected), 'states_ids' => [config('constants.states.paid')]], []);
                if (length($paid_invoices) > 0) {
                    $this->dispatchBrowserEvent('notify', ['content' => __('sales.paid_invoices_selected'), 'type' => 'error']);
                } else {
                    SalesInvoice::whereIn('id', array_keys($this->selected))->update(['state_id' => config('constants.states.paid'), 'paid_date' => $this->paid_date]);
                    $this->selected=[];
                }

            } else {
                $this->dispatchBrowserEvent('notify', ['content' => __('sales.no_date_selected'), 'type' => 'error']);
            }

        } else {
            $this->dispatchBrowserEvent('notify', ['content' => __('sales.no_invoices_selected'), 'type' => 'info']);
        }
        $this->dispatchBrowserEvent('sentmodal', ['open' => false]);
    }
    public function markSentInvoices()
    {
        $this->selected = Arr::where($this->selected, function($value, $key) {
            return $value;
        });
        if (length($this->selected) > 0) {
            if ($this->sent_date) {
                $sent_invoices = SalesInvoice::emtGet(0, -1, [], ['sinvoice_ids' => array_keys($this->selected), 'mark_sent' => true]);
                if (length($sent_invoices) > 0) {
                    $this->dispatchBrowserEvent('notify', ['content' => __('sales.sent_invoices_selected'), 'type' => 'error']);
                } else {
                    SalesInvoice::whereIn('id', array_keys($this->selected))->where('state_id', config('constants.states.pending'))->update(['state_id' => config('constants.states.sent'), 'sent_date' => $this->sent_date]);
                    SalesInvoice::whereIn('id', array_keys($this->selected))->where('state_id', '<>', config('constants.states.pending'))->update(['sent_date' => $this->sent_date]);
                    $this->selected=[];
                }

            } else {
                $this->dispatchBrowserEvent('notify', ['content' => __('sales.no_date_selected'), 'type' => 'error']);
            }

        } else {
            $this->dispatchBrowserEvent('notify', ['content' => __('sales.no_invoices_selected'), 'type' => 'info']);
        }
        $this->dispatchBrowserEvent('paidmodal', ['open' => false]);
    }
    public function sendInvoicesModal()
    {
        $this->selected = Arr::where($this->selected, function($value, $key) {
            return $value;
        });
        if (length($this->selected) > 0) {
            $this->empty_email_invoices = SalesInvoice::emtGet(0, -1, [], ['sinvoice_ids' => array_keys($this->selected), 'with_out_invoice_email' => true], ['thirdparty']);
            $this->email_invoices = SalesInvoice::emtGet(0, -1, [], ['sinvoice_ids' => array_keys($this->selected), 'with_invoice_email' => true], []);
            $this->dispatchBrowserEvent('sendmodal', ['open' => true]);
        } else {
            $this->dispatchBrowserEvent('notify', ['content' => __('sales.no_invoices_selected'), 'type' => 'info']);
        }
    }
    public function sendInvoices()
    {
        ini_set('max_execution_time', 120);
        if (length($this->selected) > 0 && length($this->email_invoices) > 0) {
            $validator = Validator::make(['email_bcc' => $this->email_bcc], ['email_bcc' => ['nullable', new Emails]], [], ['email_bcc' => 'e-mail']);
            $validator->validate();
            $this->email_invoices = SalesInvoice::emtGet(0, -1, [], ['sinvoice_ids' => array_keys($this->selected), 'with_invoice_email' => true], []);
            foreach ($this->email_invoices as $invoice) {
                $emails = explode(',', clean_email($invoice->email));
                if (env('APP_ENV', 'local') == 'local') {
                    $emails = [auth()->user()->email];
                }
                $emails_bcc = ($this->send_copy) ? explode(',', clean_email($this->email_bcc)) : [];
                Notification::route('mail', $emails)->notify(new SendInvoice(invoice: $invoice, from: session('company')->email, bcc: $emails_bcc, extra_text: $this->email_text));
                $invoice->sent_date = empty($invoice->sent_date) ? today() : $invoice->sent_date;
                $invoice->state_id = ($invoice->state_id == config('constants.states.pending')) ? config('constants.states.sent') : $invoice->state_id;
                $invoice->save();
            }
            $this->selected=[];
            $this->dispatchBrowserEvent('notify', ['content' => trans_choice('sales.invoices_sent_success', 2), 'type' => 'info']);
        } else {
            $this->dispatchBrowserEvent('notify', ['content' => __('sales.no_invoices_selected'), 'type' => 'info']);
        }
        $this->dispatchBrowserEvent('sendmodal', ['open' => false]);
    }
    public function assignToInvoices()
    {
        $this->selected = Arr::where($this->selected, function($value, $key) {
            return $value;
        });
        $this->assigned_to = empty($this->assigned_to) ? null : $this->assigned_to;
        if (length($this->selected) > 0) {
                SalesInvoice::whereIn('id', array_keys($this->selected))->update(['assigned_to' => $this->assigned_to]);
                $this->selected=[];
        } else {
            $this->dispatchBrowserEvent('notify', ['content' => __('sales.no_invoices_selected'), 'type' => 'info']);
        }
        $this->dispatchBrowserEvent('assigntomodal', ['open' => false]);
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
            'states_ids' => $this->filter_states,
            'date' => !empty($this->filter_date[0]) ? $this->filter_date : [],
            'fiscal_year' => $this->working_fiscal_year,
            'thirdparties_ids' => $this->filter_thirdparties,
            'assigned_to' => (auth()->user()->commission_on_invoices) ? [auth()->user()->id] : $this->filter_assigned_to,
            'amount' => $this->filter_amount,
        ];
        $invoices = SalesInvoice::emtGet(0, 0, [$this->sortBy => $this->sortDirection], $this->filters, ['thirdparty', 'state', 'sales_invoices_products']);
        $sumary = SalesInvoice::emtGetSummary($this->filters);

        $last_verifactu = SalesInvoice::where('company_id', session('company')->id)->whereNotNull('verifactu_data')->orderBy('id', 'desc')->first();
        $last_invoice = SalesInvoice::where('company_id', session('company')->id)->orderBy('id', 'desc')->first();

        if ($last_verifactu && $last_invoice && $last_verifactu->id != $last_invoice->id) {
            $this->verifactu_pending = true;
        } else {
            $this->verifactu_pending = false;
        }

        return view('livewire.sales.invoices', [
            'invoices' => $invoices,
            'sumary' => $sumary,
        ]);
    }
}
