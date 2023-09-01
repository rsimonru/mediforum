<?php

namespace App\Http\Livewire\Sales;

use App\Classes\PdfInvoice;
use App\Models\Project;
use App\Models\SalesInvoice;
use App\Models\SalesInvoicesProduct;
use App\Models\Thirdparty;
use App\Notifications\SendInvoice;
use App\Rules\Emails;
use Livewire\Component;
use App\Traits\WithSorting;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;

class Invoice extends Component
{
    use WithPagination;
    use WithSorting;

    public $invoice_id;
    public $invoice;
    public $line;
    public $active_tab;
    public $thirdparty_id;
    public $thirdparty;
    public $email;
    public $email_bcc;
    public $send_copy;

    protected function rules()
    {
        return [
            'thirdparty_id' => 'required',
            'invoice.bank_account_id' => 'required',
            'invoice.state_id' => 'required',
            'invoice.invoice_date' => '',
            'invoice.sent_date' => '',
            'invoice.fiscal_year' => 'required',
            'invoice.email' => ['nullable', new Emails],
            'invoice.paid_date' => '',
            'invoice.reference' => '',
            'invoice.observations' => '',
            'invoice.internal_note' => '',
            'line.base_unit' => 'required|numeric',
            'line.month' => '',
            'line.description' => 'required',
            'line.project_id' => '',
            'line.tax_type' => 'required'
        ];
    }
    protected function validationAttributes()
    {
        return [
        'thirdparty_id' => trans_choice('sales.customers', 1),
        'invoice.state_id' => trans_choice('generic.states', 1),
        'invoice.bank_account_id' => __('sales.bank_account'),
        'invoice.invoice_date' => __('sales.invoice_date'),
        'line.base_unit' => __('generic.amount'),
        'line.tax_type' => __('sales.tax_type'),
        'line.description' => __('generic.concept'),
        ];
    }

    public function mount($id=0)
    {
        $this->active_tab = 'general';
        $this->invoice_id = $id;
        if ($this->invoice_id) {
            $this->invoice = SalesInvoice::emtGet($this->invoice_id, -1, [], [], ['sales_invoices_products', 'company', 'banks_account', 'thirdparty']);
            $this->line = (length($this->invoice->sales_invoices_products) >0 ) ? $this->invoice->sales_invoices_products->first() : new SalesInvoicesProduct();
            $this->thirdparty_id = $this->invoice->thirdparty->id;
            $this->email = $this->invoice->email;
            $this->email_bcc = auth()->user()->email;
        } else {
            $this->invoice = new SalesInvoice();
            $this->line = new SalesInvoicesProduct();
            $this->thirdparty_id = null;
            $this->invoice->company_id = session('company')->id;
            $this->invoice->fiscal_year = session('working_year');
            $this->invoice->state_id = config('constants.states.pending');
        }
    }
    public function generatePDF()
    {
        $this->invoice = SalesInvoice::emtGet($this->invoice_id, -1, [], [], ['sales_invoices_products', 'company', 'banks_account']);
        $pdf = PdfInvoice::generatePDF($this->invoice);

        return response()->streamDownload(
            fn () => print($pdf),
            'Factura-'.$this->invoice->number.'.pdf',
            ['Content-Type' => 'application/pdf']
        );
    }
    public function sendPDF0()
    {
        if (empty($this->invoice->email)) {
            $this->dispatchBrowserEvent('notify', ['content' => __('sales.invoice_without_email'), 'type' => 'error']);
        } else {
            $emails = explode(',', $this->invoice->email);
            $emails = ['rsimonru@gmail.com'];
            $emails_bcc = explode(',', $this->email_bcc);
            Notification::route('mail', $emails)->notify(new SendInvoice(invoice: $this->invoice, from: null, bcc: $emails_bcc));
            $this->dispatchBrowserEvent('notify', ['content' => __('sales.invoice_sent_success'), 'type' => 'success']);
            $this->invoice->sent_date = empty($this->invoice->sent_date) ? today() : $this->invoice->sent_date;
            $this->invoice->state_id = ($this->invoice->state_id == config('constants.states.pending')) ? config('constants.states.sent') : $this->invoice->state_id;
            $this->invoice->save();
        }
    }
    public function sendPDF()
    {
        $this->resetErrorBag();
        if (empty($this->email)) {
            $this->dispatchBrowserEvent('notify', ['content' => __('sales.no_email'), 'type' => 'error']);
        } else {
            $validator = Validator::make([
                'email' => $this->email], ['email' => ['nullable', new Emails],
                'email_bcc' => $this->email_bcc], ['email_bcc' => ['nullable', new Emails],
            ]);
            $validator->validate();

            $emails = explode(',', $this->email);
            $emails = ['rsimonru@gmail.com'];
            $emails_bcc = ($this->send_copy) ? explode(',', $this->email_bcc) : [];
            Notification::route('mail', $emails)->notify(new SendInvoice(invoice: $this->invoice, from: null, bcc: $emails_bcc));
            $this->invoice->sent_date = empty($this->invoice->sent_date) ? today() : $this->invoice->sent_date;
            $this->invoice->state_id = ($this->invoice->state_id == config('constants.states.pending')) ? config('constants.states.sent') : $this->invoice->state_id;
            $this->invoice->save();
            $this->dispatchBrowserEvent('notify', ['content' => trans_choice('sales.invoices_sent_success', 1), 'type' => 'success']);
        }
        $this->dispatchBrowserEvent('sendmodal', ['open' => false]);
    }
    public function updateLineData()
    {
        $this->line->units = 1;
        $this->line->discount_type = 'P';
        $this->line->base_result = $this->line->base_unit;
        $this->line->base_line = $this->line->units * $this->line->base_result;
        $this->line->tax_unit = $this->line->base_result * $this->line->tax_type;
        $this->line->tax_line = $this->line->units * $this->line->tax_unit;
        $this->line->total_line = $this->line->base_line + $this->line->tax_line;
    }
    public function confirmDelete($state)
    {
        if ($state==true) {
            $last_invoice = SalesInvoice::where('fiscal_year', $this->invoice->fiscal_year)->where('company_id', $this->invoice->company_id)->orderBy('id', 'desc')->take(1)->get()->first();
            if ($last_invoice->id == $this->invoice->id)  {
                $this->invoice->delete();
                return redirect()->to(emt_signedRoute('sales.invoices'));
            } else {
                $this->dispatchBrowserEvent('notify', ['content' => __('sales.invoice_not_last'), 'type' => 'error']);
                $this->dispatchBrowserEvent('deletemodal', ['open' => false]);
            }
        } else {
            $this->dispatchBrowserEvent('deletemodal', ['open' => false]);
        }
    }
    public function updated($name, $value)
    {
        if ($name == 'line.project_id' || $name == 'line.month') {
            if ($this->line->project_id && $this->line->month) {
                $project = Project::find($this->line->project_id);
                // dump($project,$this->line->month);
                $this->line->base_unit = $project->month_values[$this->line->month];
                // dd($this->line->base_unit);
                $this->updateLineData();
                $this->dispatchBrowserEvent('updatenumericvalue');
            }
        }
    }
    public function saveInvoice()
    {
        // dd($this->invoice_id);
        $this->validate();
        // dump($this->invoice->paid_date);
        $this->invoice->paid_date = empty($this->invoice->paid_date) ? null : $this->invoice->paid_date;
        $this->invoice->sent_date = empty($this->invoice->sent_date) ? null : $this->invoice->sent_date;
        // dd($this);

        $this->invoice->thirdparty_id = $this->thirdparty_id;
        $this->invoice->vat = $this->thirdparty->vat;
        $this->invoice->recipient = $this->thirdparty->contact;
        $this->invoice->legal_form = $this->thirdparty->legal_form;
        $this->invoice->address = $this->thirdparty->address;
        $this->invoice->town = $this->thirdparty->town;
        $this->invoice->province = $this->thirdparty->province;
        $this->invoice->zip = $this->thirdparty->vat;
        $this->invoice->phone = $this->thirdparty->phone;
        $this->invoice->email = (empty($this->invoice->email)) ? $this->thirdparty->invoice_email : $this->invoice->email;

        $this->invoice->save();
        $this->line->sinvoice_id = $this->invoice->id;
        $this->updateLineData();
        $this->line->save();

        if (empty($this->invoice_id)) {
            return redirect()->to(emt_signedRoute('sales.invoices.id', ['id' => $this->invoice->id]));
        }
        $this->dispatchBrowserEvent('notify', ['content' => __('generic.data_saved_success'), 'type' => 'success']);
    }
    public function render()
    {
        // if (empty($this->invoice_id)) {
        //     $this->invoice->company_id = session('company')->id;
        //     $this->invoice->fiscal_year = today()->year;
        // }
        $this->thirdparty = ($this->thirdparty_id) ? Thirdparty::emtGet($this->thirdparty_id) : new Thirdparty();
        $this->updateLineData();
        return view('livewire.sales.invoice', [

        ]);
    }
}
