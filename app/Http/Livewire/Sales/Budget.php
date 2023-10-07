<?php

namespace App\Http\Livewire\Sales;

use App\Classes\PdfBudget;
use App\Models\Budget as BudgetModel;
use App\Models\BudgetsLine;
use App\Notifications\SendBudget;
use App\Rules\Emails;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;
use Livewire\Component;
use Monolog\Handler\NullHandler;

class Budget extends Component
{
    public $budget_id;
    public $budget;
    public $line;
    public $active_tab;
    public $email;
    public $email_bcc;
    public $email_text;

    protected function rules()
    {
        return [
            'budget.thirdparty_id' => 'required',
            'budget.approved_date' => '',
            'budget.state_id' => 'required',
            'budget.fiscal_year' => 'required',
            'line.description' => '',
            'line.amount' => 'required|numeric',
            'email_text' => '',
        ];
    }
    public function mount($id=0)
    {
        $this->active_tab = 'general';
        $this->budget_id = $id;
        if ($this->budget_id) {
            $this->budget = BudgetModel::emtGet($this->budget_id,0,[],[]);
            $this->line = $this->budget->budgets_lines->first();
            $this->email = $this->budget->thirdparty->email;
        } else {
            $this->budget = new BudgetModel();
            $this->line = new BudgetsLine();
            $this->budget->fiscal_year = session('working_year');
            $this->budget->state_id = config('constants.states.pending');
        }
    }
    public function confirmDelete($state)
    {
        if ($state==true) {
            $this->budget->delete();
            return redirect()->to(emt_signedRoute('sales.budgets'));
        } else {
            $this->dispatchBrowserEvent('deletemodal', ['open' => false]);
        }
    }
    public function generatePDF()
    {
        $this->budget = BudgetModel::emtGet($this->budget_id, -1, [], [], ['budgets_lines', 'company']);
        $pdf = PdfBudget::generatePDF($this->budget);

        return response()->streamDownload(
            fn () => print($pdf),
            'Presupuesto-'.$this->budget->number.'.pdf',
            ['Content-Type' => 'application/pdf']
        );
    }
    public function sendPDF()
    {
        $this->resetErrorBag();
        if (empty($this->email)) {
            $this->dispatchBrowserEvent('notify', ['content' => __('sales.no_email'), 'type' => 'error']);
        } else {
            $validator = Validator::make(['email' => $this->email], ['email' => ['nullable', new Emails]]);
            $validator->validate();

            $emails = explode(',', clean_email($this->email));
            Notification::route('mail', $emails)->notify(new SendBudget(budget: $this->budget, from: session('company')->email, extra_text: $this->email_text));
            $this->dispatchBrowserEvent('notify', ['content' => trans_choice('sales.budget_sent_success', 1), 'type' => 'success']);
        }
        $this->dispatchBrowserEvent('sendmodal', ['open' => false]);
    }
    public function saveBudget()
    {
        $this->validate();
        if (empty($this->budget->id)) {
            $this->budget->company_id = session('company')->id;
            $this->budget->state_id = config('constants.states.pending');
        }
        $this->budget->save();
        $this->line->budget_id = $this->budget->id;
        $this->line->save();

        if (empty($this->budget_id)) {
            return redirect()->to(emt_signedRoute('sales.budgets.id', ['id' => $this->budget->id]));
        }
        $this->dispatchBrowserEvent('notify', ['content' => __('generic.data_saved_success'), 'type' => 'success']);
    }
    public function render()
    {
        $this->budget->approved_date = ($this->budget->approved_date) ? $this->budget->approved_date->setTimezone(config('app.timezone')) : null;
        return view('livewire.sales.budget', [

        ]);
    }
}
