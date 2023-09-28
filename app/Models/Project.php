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
    /**
     * Get projects summary.
     *
     * @param array $aFilters
     * @return mixed Colletion
     *
     */
    public static function emtGetSummary(
        ?array $filters = []
    ) {
        $oQuery = static::selectRaw('
            count(projects.id) as documents,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[0].amount"))) as total_month_1,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[1].amount"))) as total_month_2,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[2].amount"))) as total_month_3,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[3].amount"))) as total_month_4,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[4].amount"))) as total_month_5,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[5].amount"))) as total_month_6,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[6].amount"))) as total_month_7,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[7].amount"))) as total_month_8,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[8].amount"))) as total_month_9,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[9].amount"))) as total_month_10,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[10].amount"))) as total_month_11,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[11].amount"))) as total_month_12,
            sum(
                json_unquote(json_extract(projects.month_values->"$.*", "$[0].amount")) + json_unquote(json_extract(projects.month_values->"$.*", "$[1].amount"))
                + json_unquote(json_extract(projects.month_values->"$.*", "$[2].amount")) + json_unquote(json_extract(projects.month_values->"$.*", "$[3].amount"))
                + json_unquote(json_extract(projects.month_values->"$.*", "$[4].amount")) + json_unquote(json_extract(projects.month_values->"$.*", "$[5].amount"))
                + json_unquote(json_extract(projects.month_values->"$.*", "$[6].amount")) + json_unquote(json_extract(projects.month_values->"$.*", "$[7].amount"))
                + json_unquote(json_extract(projects.month_values->"$.*", "$[8].amount")) + json_unquote(json_extract(projects.month_values->"$.*", "$[9].amount"))
                + json_unquote(json_extract(projects.month_values->"$.*", "$[10].amount")) + json_unquote(json_extract(projects.month_values->"$.*", "$[11].amount"))
            ) as total_months
        ');
        $oQuery = static::dlApplyFilters($oQuery, $filters);

        return $oQuery->get()->first();
    }
    /**
     * Get projects summary.
     *
     * @param array $aFilters
     * @return mixed Colletion
     *
     */
    public static function emtGetSummaryByCustormers(
        int $records_in_page = 0,
        array $sort = [],
        array $filters = []
    ) {
        $oQuery = static::selectRaw('
            t.id,
            t.legal_form,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[0].amount"))) as total_month_1,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[1].amount"))) as total_month_2,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[2].amount"))) as total_month_3,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[3].amount"))) as total_month_4,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[4].amount"))) as total_month_5,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[5].amount"))) as total_month_6,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[6].amount"))) as total_month_7,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[7].amount"))) as total_month_8,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[8].amount"))) as total_month_9,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[9].amount"))) as total_month_10,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[10].amount"))) as total_month_11,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[11].amount"))) as total_month_12,
            sum(
                json_unquote(json_extract(projects.month_values->"$.*", "$[0].amount")) + json_unquote(json_extract(projects.month_values->"$.*", "$[1].amount"))
                + json_unquote(json_extract(projects.month_values->"$.*", "$[2].amount")) + json_unquote(json_extract(projects.month_values->"$.*", "$[3].amount"))
                + json_unquote(json_extract(projects.month_values->"$.*", "$[4].amount")) + json_unquote(json_extract(projects.month_values->"$.*", "$[5].amount"))
                + json_unquote(json_extract(projects.month_values->"$.*", "$[6].amount")) + json_unquote(json_extract(projects.month_values->"$.*", "$[7].amount"))
                + json_unquote(json_extract(projects.month_values->"$.*", "$[8].amount")) + json_unquote(json_extract(projects.month_values->"$.*", "$[9].amount"))
                + json_unquote(json_extract(projects.month_values->"$.*", "$[10].amount")) + json_unquote(json_extract(projects.month_values->"$.*", "$[11].amount"))
            ) as total_months
        ')
        ->join('thirdparties as t', 't.id', 'projects.thirdparty_id');
        $oQuery = static::dlApplyFilters($oQuery, $filters);

        foreach ($sort as $key => $value) {
            $oQuery->orderBy($key, $value);
        }

        $oQuery->groupBy('projects.thirdparty_id');

        return static::getModelData($oQuery, 0, $records_in_page);
    }
    /**
     * Get projects summary.
     *
     * @param array $aFilters
     * @return mixed Colletion
     *
     */
    public static function emtGetSummaryByCompanies(
        int $records_in_page = 0,
        array $sort = [],
        array $filters = []
    ) {
        $oQuery = static::selectRaw('
            c.id,
            c.legal_form,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[0].amount"))) as total_month_1,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[1].amount"))) as total_month_2,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[2].amount"))) as total_month_3,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[3].amount"))) as total_month_4,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[4].amount"))) as total_month_5,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[5].amount"))) as total_month_6,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[6].amount"))) as total_month_7,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[7].amount"))) as total_month_8,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[8].amount"))) as total_month_9,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[9].amount"))) as total_month_10,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[10].amount"))) as total_month_11,
            sum(json_unquote(json_extract(projects.month_values->"$.*", "$[11].amount"))) as total_month_12,
            sum(
                json_unquote(json_extract(projects.month_values->"$.*", "$[0].amount")) + json_unquote(json_extract(projects.month_values->"$.*", "$[1].amount"))
                + json_unquote(json_extract(projects.month_values->"$.*", "$[2].amount")) + json_unquote(json_extract(projects.month_values->"$.*", "$[3].amount"))
                + json_unquote(json_extract(projects.month_values->"$.*", "$[4].amount")) + json_unquote(json_extract(projects.month_values->"$.*", "$[5].amount"))
                + json_unquote(json_extract(projects.month_values->"$.*", "$[6].amount")) + json_unquote(json_extract(projects.month_values->"$.*", "$[7].amount"))
                + json_unquote(json_extract(projects.month_values->"$.*", "$[8].amount")) + json_unquote(json_extract(projects.month_values->"$.*", "$[9].amount"))
                + json_unquote(json_extract(projects.month_values->"$.*", "$[10].amount")) + json_unquote(json_extract(projects.month_values->"$.*", "$[11].amount"))
            ) as total_months
        ')
        ->join('companies as c', 'c.id', 'projects.company_id');
        $oQuery = static::dlApplyFilters($oQuery, $filters);

        foreach ($sort as $key => $value) {
            $oQuery->orderBy($key, $value);
        }

        $oQuery->groupBy('projects.company_id');

        return static::getModelData($oQuery, 0, $records_in_page);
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
