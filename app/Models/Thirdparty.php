<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\WithExtensions;
use Illuminate\Database\Eloquent\SoftDeletes;

class Thirdparty extends Model
{
    use HasFactory;
    use WithExtensions;
    use SoftDeletes;

    /**
     * Get permissions
     *
     * @param int $iModels_id
     * @param int $iRecordsInPage
     * @param array $aSort (attribute => 'asc'/'desc')
     * @param array $aFilters
     * @return mixed Collection
     *
     */
    public static function emtGet(
        int $model_id=0,
        int $records_in_page = 0,
        array $sort = [],
        array $filters = [],
        array $with = []
    ) {

        $oQuery = static::select('thirdparties.*')
        ->when($model_id>0, function($query) use ($model_id) {
            return $query->where('thirdparties.id', $model_id);
        });

        $oQuery = static::dlApplyFilters($oQuery, $filters);

        foreach ($sort as $key => $value) {
            $oQuery->orderBy($key, $value);
        }
        // $oQuery->dd();
        return static::getModelData($oQuery, $model_id, $records_in_page, $with);
    }
    public static function dlApplyFilters(
        $oQuery,
        ?array $filters = []
    ) {

        $oQuery->when(isset($filters['vat']) && !empty($filters['vat']), function($query) use ($filters) {
            return $query->where('thirdparties.vat', $filters['vat']);
        })
        ->when(isset($filters['legal_form']) && !empty($filters['legal_form']), function($query) use ($filters) {
            return $query->where('thirdparties.legal_form', 'like', '%'.$filters['legal_form'].'%');
        })
        ->when(isset($filters['email']) && !empty($filters['email']), function($query) use ($filters) {
            return $query->where('thirdparties.legal_form', 'email', '%'.$filters['email'].'%');
        })
        ->when(isset($filters['is_customer']) && $filters['is_customer'] !== null, function($query) use ($filters) {
            return $query->where('thirdparties.is_customer', $filters['is_customer']);
        })
        ->when(isset($filters['is_supplier']) && $filters['is_supplier'] !== null, function($query) use ($filters) {
            return $query->where('thirdparties.is_supplier', $filters['is_supplier']);
        })
        ->when(isset($filters['search']) && !empty($filters['search']), function($query) use ($filters) {
            return $query->where(function ($query) use ($filters){
                $query->where('thirdparties.legal_form', 'like', '%'.$filters['search'].'%')
                ->orWhere('thirdparties.email', 'like', '%'.$filters['search'].'%')
                ->orWhere('thirdparties.invoice_email', 'like', '%'.$filters['search'].'%')
                ->orWhere('thirdparties.vat', 'like', '%'.$filters['search'].'%');
            });
        });

        return $oQuery;
    }

    public function save(array $options = array(), $do_log = true)
    {
        if (empty($this->customer_number) && $this->is_customer){
            $sequential = DocumentsSequential::where('model', 'App\Models\Customer')->first();
            $this->customer_number = '43:'.$sequential->sequential;
            $this->customers_sequential = $sequential->sequential;
            $sequential->increment('sequential');
        }
        if (empty($this->supplier_number) && $this->is_supplier){
            $sequential = DocumentsSequential::where('model', 'App\Models\Supplier')->first();
            $this->supplier_number = '40:'.$sequential->sequential;
            $this->suppliers_sequential = $sequential->sequential;
            $sequential->increment('sequential');
        }
        parent::save($options, $do_log);
    }
}
