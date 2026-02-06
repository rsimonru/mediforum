<?php

namespace App\Http\Livewire\Admin;

use App\Models\Company as CompanyModel;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Spatie\Image\Image as SpatieImage;

class Company extends Component
{
    use WithFileUploads;

    public $session_user;
    public $company_id;
    public $company;
    public $logo;
    public $bUploadLogoImageModal;
    public $certificate;
    public $active_tab;

    protected function rules()
    {
        return [
            'company.name' => 'required|min:4',
            'company.legal_form' => 'required|min:4',
            'company.vat' => 'required|spanish_tax_number',
            'company.code' => 'required|min:2',
            'company.web_url' => 'required|url',
            'company.email' => 'nullable|email:dns',
            'company.address' => 'required|min:8',
            'company.town' => 'required|min:3',
            'company.province' => 'required|min:3',
            'company.zip' => 'required|digits:5',
            'company.phone' => '',
            // 'company.fiscal_start_month' => 'required|numeric|min:1|max:12',
            // 'company.fiscal_end_month' => 'required|numeric|min:1|max:12',
            'company.active' => '',
            'company.email_invoice_template' => '',
            'company.email_budget_template' => '',
            'company.email_proposal_template' => '',
            'certificate' => 'nullable|max:256',
            'company.certificate_password' => '',
            'company.certificate_expiration' => 'nullable|date',
        ];
    }

    public function mount($id=0)
    {
        $this->company_id = $id;
        $this->active_tab = 'general';
    }

    public function saveCompany()
    {
        $this->validate();

        if (!empty($this->certificate)) {
            if (!Storage::exists('companies/' . $this->company->id)) {
                Storage::makeDirectory('companies/' . $this->company->id);
            }
            $path = $this->certificate->storeAs('companies/' . $this->company->id,'certificate-'.date('Y').'.'.pathinfo($this->certificate->getFilename())['extension']);
            $this->company->certificate_path = $path;
        }

        $this->company->save();

        if (empty($this->company_id) && !empty($this->company->id)) {
            return redirect()->to(emt_signedRoute('admin.companies.id', ['id' => $this->company->id]));
        }
        $this->dispatchBrowserEvent('notify', ['content' => __('generic.data_saved_success'), 'type' => 'success']);
    }
    public function logoSave()
    {
        $this->validate([
            'logo' => 'image|max:2048', // 2MB Max
        ]);

        if (!Storage::exists('public/companies/' . $this->company->id)) {
            Storage::makeDirectory('public/companies/' . $this->company->id, 0775, true);
        }

        $path = $this->logo->storeAs('public/companies/' . $this->company->id,'logo_ori.'.pathinfo($this->logo->getFilename())['extension']);

        $save_path = pathinfo($path)['dirname'];
        SpatieImage::load(storage_path('app/'.$path))->height(45)->save(storage_path('app/'.$save_path).'/logo_peq.png');
        SpatieImage::load(storage_path('app/'.$path))->height(125)->save(storage_path('app/'.$save_path).'/logo_med.png');
        SpatieImage::load(storage_path('app/'.$path))->height(250)->save(storage_path('app/'.$save_path).'/logo_gran.png');
        SpatieImage::load(storage_path('app/'.$path))->height(85)->save(storage_path('app/'.$save_path).'/logo_impresos.png');
        SpatieImage::load(storage_path('app/'.$path))->height(30)->save(storage_path('app/'.$save_path).'/favicon.png');

        $this->dispatchBrowserEvent('uploadmodal', ['open' => false]);
    }

    public function render()
    {
        if ($this->company_id) {
            $this->company = CompanyModel::emtGet($this->company_id);
        } else {
            $this->company = new CompanyModel();
        }

        return view('livewire.admin.company');
    }
}
