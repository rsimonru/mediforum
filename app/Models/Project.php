<?php

namespace App\Models;

use App\Traits\WithExtensions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory;
    use SoftDeletes;
    use WithExtensions;

    protected $casts = [
        'month_values' => 'json',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get records.
     *
     * @param int $model_id
     * @param int $records_in_page
     * @param array $sort (attribute => 'asc'/'desc')
     * @param array $filters
     * @return mixed Colletion
     *
     */
    public static function emtGet(
        ?int $model_id = 0,
        int $records_in_page = 0,
        array $sort = [],
        ?array $filters = [],
        array $with = [],
        string $paginatorName = 'page'
    ) {

        $query = static::select('projects.*', 't.legal_form')
        ->join('thirdparties as t', 't.id', 'projects.thirdparty_id')
        ->when($model_id > 0, function ($query) use ($model_id) {
            return $query->where('projects.id', $model_id);
        })
        ;

        $query = static::dlApplyFilters($query, $filters);

        foreach ($sort as $key => $value) {
            $query->orderBy($key, $value);
        }

        return static::getModelData($query, $model_id, $records_in_page, $with, $paginatorName);
    }

    public static function dlApplyFilters(
        $query,
        ?array $filters = []
    ) {

        $query->when(isset($filters['project_ids']) && !empty($filters['project_ids']), function($query) use ($filters) {
            $query->whereIn('projects.id', $filters['project_ids']);
        })
        ->when(isset($filters['company_id']) && !empty($filters['company_id']), function($query) use ($filters) {
            return $query->where('projects.company_id', $filters['company_id']);
        })
        ->when(isset($filters['thirdparty_id']) && !empty($filters['thirdparty_id']), function($query) use ($filters) {
            return $query->where('projects.thirdparty_id', $filters['thirdparty_id']);
        })
        ->when(isset($filters['thirdparties_ids']) && !empty($filters['thirdparties_ids']), function($query) use ($filters) {
            return $query->whereIn('projects.thirdparty_id', $filters['thirdparties_ids']);
        })
        ->when(isset($filters['fiscal_year']) && !empty($filters['fiscal_year']), function($query) use ($filters) {
            return $query->where('projects.fiscal_year', $filters['fiscal_year']);
        })
        ->when(isset($filters['search']) && !empty($filters['search']), function($query) use ($filters) {
            return $query->where(function ($query) use ($filters){
                $query->where('t.legal_form', 'like', '%'.$filters['search'].'%')
                ->orWhere('projects.name', 'like', '%'.$filters['search'].'%')
                ->orWhere('t.vat', 'like', '%'.$filters['search'].'%');
            });
        })
        ;

        return $query;
    }
    public function company() {
        return $this->hasOne(Company::class, 'id', 'company_id');
    }
    public function thirdparty() {
        return $this->hasOne(Thirdparty::class, 'id', 'thirdparty_id');
    }
    public function sales_invoices_products() {
        return $this->hasMany(SalesInvoicesProduct::class, 'project_id', 'id');
    }

}
