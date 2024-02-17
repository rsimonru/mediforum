<?php

namespace App\Models;

use App\Models\Scopes\CompanyScope;
use App\Traits\WithExtensions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use PHPUnit\Util\GlobalState;

class ExpensesBudget extends Model
{
    use HasFactory;
    use SoftDeletes;
    use WithExtensions;

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new CompanyScope);
    }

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
        array $with = []
    ) {
        $query = static::select('expenses_budgets.*')
        ->selectRaw('
            sum(e.amount) as amount
        ')
        ->leftJoin('expenses as e', 'e.budget_id', 'expenses_budgets.id')
        ->join('expenses_categories as c', 'c.id', 'expenses_budgets.category_id')
        ->when($model_id > 0, function ($query) use ($model_id) {
            return $query->where('expenses_budgets.id', $model_id);
        })
        ;

        $query = static::dlApplyFilters($query, $filters);

        $query->groupBy('expenses_budgets.id');

        foreach ($sort as $key => $value) {
            $query->orderBy($key, $value);
        }

        return static::getModelData($query, $model_id, $records_in_page, $with);
    }

    public static function dlApplyFilters(
        $query,
        ?array $filters = []
    ) {

        $query->when(isset($filters['expenses_ids']) && !empty($filters['expenses_ids']), function($query) use ($filters) {
            $query->whereIn('expenses_budgets.id', $filters['expenses_ids']);
        })
        ->when(isset($filters['company_id']) && !empty($filters['company_id']), function($query) use ($filters) {
            $query->where('expenses_budgets.company_id', $filters['company_id']);
        })
        ->when(isset($filters['categories_ids']) && !empty($filters['categories_ids']), function($query) use ($filters) {
            $query->whereIn('expenses_budgets.category_id', $filters['categories_ids']);
        })
        ->when(isset($filters['fiscal_year']) && !empty($filters['fiscal_year']), function($query) use ($filters) {
            return $query->where('expenses_budgets.fiscal_year', $filters['fiscal_year']);
        })
        ->when(isset($filters['date']) && !empty($filters['date']), function ($query) use ($filters) {
            return $query->whereBetween('expenses_budgets.' . $filters['date'][0], [$filters['date'][1], $filters['date'][2]]);
        })
        ->when(isset($filters['search']) && !empty($filters['search']), function($query) use ($filters) {
            return $query->where(function ($query) use ($filters){
                $query->where('expenses_budgets.description', 'like', '%'.$filters['search'].'%')
                ->orWhereRaw('LOWER(JSON_EXTRACT(c.name, "$.'.app()->getLocale().'")) like ?', ['"%' . strtolower($filters['search']) . '%"']);
            });
        });

        return $query;
    }
    public static function emtGetSummaryByCompanies(
        int $records_in_page = 0,
        array $sort = [],
        array $filters = [],
        $globalScope = true
    ) {
        $filters['company_id'] = null;
        $oQuery = static::selectRaw('
            c.id,
            c.legal_form,
            sum(ex.amount) as base_line
        ')
        ->join('companies as c', 'c.id', 'expenses_budgets.company_id')
        ->leftJoin('expenses as ex', 'ex.budget_id', 'expenses_budgets.id');

        if (!$globalScope) {
            $oQuery->withoutGlobalScope(CompanyScope::class);
        }

        $oQuery = static::dlApplyFilters($oQuery, $filters);

        foreach ($sort as $key => $value) {
            $oQuery->orderBy($key, $value);
        }

        $oQuery->groupBy('expenses_budgets.company_id');

        return static::getModelData($oQuery, 0, $records_in_page);
    }
    public static function emtGetSummary(
        ?array $filters = [],
        $globalScope = true
    ) {
        $oQuery = static::selectRaw('
            count(distinct expenses_budgets.id) as documents,
            count(distinct expenses_budgets.category_id) as categories,
            sum(e.amount) as amount
        ')
        ->join('expenses as e', 'e.budget_id', 'expenses_budgets.id')
        ->join('expenses_categories as c', 'c.id', 'expenses_budgets.category_id');
        if (!$globalScope) {
            $oQuery->withoutGlobalScope(CompanyScope::class);
        }

        $oQuery = static::dlApplyFilters($oQuery, $filters);

        return $oQuery->get()->first();
    }
    public function save(array $options = array(), $do_log = true)
    {
        $is_new = empty($this->id) ? true : false;
        if ($is_new){
            $this->company_id = empty($this->company_id) ? session('company')->id : $this->company_id;
        }
        parent::save($options, $do_log);
    }

    public function company() {
        return $this->hasOne(Company::class, 'id', 'company_id');
    }
    public function category() {
        return $this->hasOne(ExpensesCategory::class, 'id', 'category_id');
    }
    public function expenses() {
        return $this->hasMany(Expense::class, 'budget_id', 'id');
    }
}
