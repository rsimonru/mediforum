<?php

namespace App\Http\Livewire\Thirdparties;

use App\Models\Budget;
use App\Models\Project;
use App\Models\SalesInvoice;
use App\Models\Thirdparty as ThirdpartyModel;
use App\Rules\Emails;
use Livewire\Component;
use App\Traits\WithSorting;
use Livewire\WithPagination;

class Thirdparty extends Component
{
    use WithPagination;
    use WithSorting;

    public $thirdparty_id;
    public $thirdparty;
    public $active_tab;

    protected function rules()
    {
        return [
            'thirdparty.legal_form' => 'required|min:4',
            'thirdparty.vat' => 'required|min:4',
            'thirdparty.vat' => 'required|'.(($this->thirdparty->foreign)?'min:5|max:25':'spanish_tax_number'),
            'thirdparty.foreign' => 'nullable|boolean',
            'thirdparty.tax_exempt' => 'nullable|boolean',
            'thirdparty.email' => 'required|email:rfc,dns',
            'thirdparty.invoice_email' => ['nullable', new Emails],
            'thirdparty.contact' => '',
            'thirdparty.customer_number' => '',
            'thirdparty.supplier_number' => '',
            'thirdparty.address' => '',
            'thirdparty.town' => '',
            'thirdparty.province' => '',
            'thirdparty.zip' => '',
            'thirdparty.phone' => '',
            'thirdparty.mobile' => '',
            'thirdparty.observations' => '',
            'thirdparty.is_customer' => '',
            'thirdparty.is_supplier' => '',
        ];
    }
    public function mount($id=0)
    {
        $this->active_tab = 'invoices';
        $this->thirdparty_id = $id;
        if ($this->thirdparty_id) {
            $this->thirdparty = ThirdpartyModel::emtGet($this->thirdparty_id,0,[],[]);
        } else {
            $this->thirdparty = new ThirdpartyModel();
        }
    }
    public function confirmDelete($state)
    {
        if ($state==true) {
            if (SalesInvoice::where('thirdparty_id', $this->thirdparty->id)->count() > 0 || Budget::where('thirdparty_id', $this->thirdparty->id)->count() > 0){
                $this->dispatchBrowserEvent('notify', ['content' => __('generic.customer_with_documents'), 'type' => 'error']);
                $this->dispatchBrowserEvent('deletemodal', ['open' => false]);
            } else {
                $this->thirdparty->delete();
                return redirect()->to(emt_signedRoute('thirdparties.thirdparties'));
            }
        } else {
            $this->dispatchBrowserEvent('deletemodal', ['open' => false]);
        }
    }
    public function saveThirdparty()
    {
        $this->validate();
        $this->thirdparty->foreign = ($this->thirdparty->foreign === true) ? 1 : 0;
        $this->thirdparty->save();
        if (empty($this->thirdparty_id)) {
            return redirect()->to(emt_signedRoute('thirdparties.thirdparties.id', ['id' => $this->thirdparty->id]));
        }
        $this->dispatchBrowserEvent('notify', ['content' => __('generic.data_saved_success'), 'type' => 'success']);
    }
    public function render()
    {
        $filters=[
            'company_id' => session('company')->id,
            'thirdparty_id' => empty($this->thirdparty_id) ? -1 : $this->thirdparty_id,
        ];
        $thirdparty_invoices = SalesInvoice::emtGet(0, 10, ['invoice_date' => 'desc'], $filters, ['state'], 'pageInvoices');
        $thirdparty_budgets = Budget::emtGet(0, 10, ['created_at' => 'desc'], $filters, ['state'], 'pageBudgets');
        $thirdparty_services = Project::emtGet(0, 10, ['id' => 'desc'], $filters, ['thirdparty'], 'pageProjects');
        return view('livewire.thirdparties.thirdparty', [
            'thirdparty_invoices' => $thirdparty_invoices,
            'thirdparty_budgets' => $thirdparty_budgets,
            'thirdparty_services' => $thirdparty_services,
        ]);
    }
}
