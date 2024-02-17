<?php

namespace App\Http\Livewire\Sales;

use App\Classes\PdfProposal;
use App\Models\Budget;
use App\Models\BudgetsLine;
use App\Models\Proposal as ProposalModel;
use App\Models\ProposalsLine;
use App\Notifications\SendProposal;
use App\Rules\Emails;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;
use Livewire\Component;
use Monolog\Handler\NullHandler;

class Proposal extends Component
{
    public $proposal_id;
    public $proposal;
    public $line;
    public $active_tab;
    public $email;
    public $email_bcc;
    public $email_text;

    protected function rules()
    {
        return [
            'proposal.thirdparty_id' => 'required',
            'proposal.approved_date' => '',
            'proposal.notice_date' => '',
            'proposal.state_id' => 'required',
            'proposal.fiscal_year' => 'required',
            'line.description' => '',
            'line.amount' => 'required|numeric',
            'email_text' => '',
        ];
    }
    public function mount($id=0)
    {
        $this->active_tab = 'general';
        $this->proposal_id = $id;
        if ($this->proposal_id) {
            $this->proposal = ProposalModel::emtGet($this->proposal_id,0,[],[]);
            $this->line = $this->proposal->proposals_lines->first();
            $this->email = $this->proposal->thirdparty->email;
        } else {
            $this->proposal = new ProposalModel();
            $this->line = new ProposalsLine();
            $this->proposal->fiscal_year = session('working_year');
            $this->proposal->state_id = config('constants.states.pending');
        }
    }
    public function confirmDelete($state)
    {
        if ($state==true) {
            $this->proposal->delete();
            return redirect()->to(emt_signedRoute('sales.proposals'));
        }
        $this->dispatchBrowserEvent('deletemodal', ['open' => false]);
    }
    public function confirmCreateBudget($state)
    {
        if ($state==true) {
            $budget = new Budget();
            $budget->company_id = $this->proposal->company_id;
            $budget->thirdparty_id = $this->proposal->thirdparty_id;
            $budget->state_id = config('constants.states.pending');
            $budget->save();

            foreach ($this->proposal->proposals_lines as $line) {
                $bline = new BudgetsLine();
                $bline->budget_id = $budget->id;
                $bline->description = $line->description;
                $bline->amount = $line->amount;
                $bline->save();
            }

            $this->dispatchBrowserEvent('notify', ['content' => __('sales.budget_create_success'), 'type' => 'success']);
        } else {
            $this->dispatchBrowserEvent('createbudgetmodal', ['open' => false]);
        }
    }
    public function generatePDF()
    {
        $this->proposal = ProposalModel::emtGet($this->proposal_id, -1, [], [], ['proposals_lines', 'company']);
        $pdf = PdfProposal::generatePDF($this->proposal);

        return response()->streamDownload(
            fn () => print($pdf),
            'Propuesta-'.$this->proposal->number.'.pdf',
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
            Notification::route('mail', $emails)->notify(new SendProposal(proposal: $this->proposal, from: session('company')->email, extra_text: $this->email_text));
            $this->dispatchBrowserEvent('notify', ['content' => trans_choice('sales.proposal_sent_success', 1), 'type' => 'success']);
        }
        $this->dispatchBrowserEvent('sendmodal', ['open' => false]);
    }
    public function saveProposal()
    {
        $this->validate();
        if (empty($this->proposal->id)) {
            $this->proposal->company_id = session('company')->id;
            $this->proposal->asigned_to = auth()->user()->id;
            $this->proposal->state_id = config('constants.states.pending');
        }
        $this->proposal->save();
        $this->line->proposal_id = $this->proposal->id;
        $this->line->save();

        if (empty($this->proposal_id)) {
            return redirect()->to(emt_signedRoute('sales.proposals.id', ['id' => $this->proposal->id]));
        }
        $this->dispatchBrowserEvent('notify', ['content' => __('generic.data_saved_success'), 'type' => 'success']);
    }
    public function render()
    {
        $this->proposal->approved_date = ($this->proposal->approved_date) ? $this->proposal->approved_date->setTimezone(config('app.timezone')) : null;
        return view('livewire.sales.proposal', [

        ]);
    }
}
