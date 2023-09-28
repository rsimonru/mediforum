<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\WithExtensions;
use Illuminate\Database\Eloquent\SoftDeletes;

class Budget extends Model
{
    use HasFactory;
    use WithExtensions;
    use SoftDeletes;

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'approved_date' => 'datetime',
    ];

    /**
     * Get budgets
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
        array $with = [],
        string $paginatorName = 'page'
    ) {

        $oQuery = static::select('budgets.*')
        ->selectRaw('sum(bl.amount) as amount')
        ->join('thirdparties as t', 't.id', 'budgets.thirdparty_id')
        ->leftJoin('budgets_lines as bl', 'bl.budget_id', 'budgets.id')
        ->when($model_id>0, function($query) use ($model_id) {
            return $query->where('budgets.id', $model_id);
        });

        $oQuery = static::dlApplyFilters($oQuery, $filters);

        $oQuery->groupBy('budgets.id');

        foreach ($sort as $key => $value) {
            $oQuery->orderBy($key, $value);
        }
        // $oQuery->dd();
        return static::getModelData($oQuery, $model_id, $records_in_page, $with, $paginatorName);
    }
    public static function dlApplyFilters(
        $oQuery,
        ?array $filters = []
    ) {

        $oQuery->when(isset($filters['budget_ids']) && !empty($filters['budget_ids']), function($query) use ($filters) {
            return $query->whereIn('budgets.id', $filters['budget_ids']);
        })
        ->when(isset($filters['company_id']) && !empty($filters['company_id']), function($query) use ($filters) {
            return $query->where('budgets.company_id', $filters['company_id']);
        })
        ->when(isset($filters['thirdparty_id']) && !empty($filters['thirdparty_id']), function($query) use ($filters) {
            return $query->where('budgets.thirdparty_id', $filters['thirdparty_id']);
        })
        ->when(isset($filters['states_ids']) && !empty($filters['states_ids']), function($query) use ($filters) {
            return $query->whereIn('budgets.state_id', $filters['states_ids']);
        })
        ->when(isset($filters['legal_form']) && !empty($filters['legal_form']), function($query) use ($filters) {
            return $query->where('t.legal_form', 'like', '%'.$filters['legal_form'].'%');
        })
        ->when(isset($filters['email']) && !empty($filters['email']), function($query) use ($filters) {
            return $query->where('t.email', 'email', '%'.$filters['email'].'%');
        })
        ->when(isset($filters['email']) && !empty($filters['email']), function($query) use ($filters) {
            return $query->where('t.legal_form', 'email', '%'.$filters['email'].'%');
        })
        ->when(isset($filters['date']) && !empty($filters['date']), function ($query) use ($filters) {
            return $query->whereBetween('budgets.' . $filters['date'][0], [$filters['date'][1], $filters['date'][2]]);
        })
        ->when(isset($filters['fiscal_year']) && !empty($filters['fiscal_year']), function($query) use ($filters) {
            return $query->where('budgets.fiscal_year', $filters['fiscal_year']);
        })
        ->when(isset($filters['search']) && !empty($filters['search']), function($query) use ($filters) {
            return $query->where(function ($query) use ($filters){
                $query->where('t.legal_form', 'like', '%'.$filters['search'].'%')
                ->orWhere('t.email', 'like', '%'.$filters['search'].'%')
                ->orWhere('t.vat', 'like', '%'.$filters['search'].'%');
            });
        });

        return $oQuery;
    }
    /**
     * Get sales summary.
     *
     * @param array $aFilters
     * @return mixed Colletion
     *
     */
    public static function emtGetSummary(
        ?array $filters = []
    ) {
        $oQuery = static::selectRaw('
            count(distinct budgets.id) as documents,
            sum(bl.amount) as amount
        ')
        ->join('thirdparties as t', 't.id', 'budgets.thirdparty_id')
        ->leftJoin('budgets_lines as bl', 'bl.budget_id', 'budgets.id');
        $oQuery = static::dlApplyFilters($oQuery, $filters);

        return $oQuery->get()->first();
    }

    public function save(array $options = array(), $do_log = true)
    {
        $is_new = empty($this->id) ? true : false;

        if ($is_new){
            $current_year = date("Y");
            $this->fiscal_year = empty($this->fiscal_year) ? $current_year : $this->fiscal_year;
            $this->company_id = empty($this->company_id) ? session('company')->id : $this->company_id;
            $last_budget = Budget::where('fiscal_year', $this->fiscal_year)->where('company_id', $this->company_id)->orderBy('id', 'desc')->take(1)->get()->first();
            // if ($current_year == $this->fiscal_year) {
            //     $sequential = DocumentsSequential::where('model', static::class)->where('company_id', $this->company_id)->first();
            //     $this->number = $this->fiscal_year.'-'.sprintf('%04d', $sequential->sequential);
            //     $sequential->increment('sequential');
            // } else {
                // $sequential = ($last_budget) ? substr($last_budget->number, 5) + 1 : 1;
                $sequential = ($last_budget) ? $last_budget->sequential + 1 : 1;
                $this->number = $this->fiscal_year.'-'.sprintf('%04d', $sequential);
            // }
        }
        parent::save($options, $do_log);
    }
    public function delete($do_log = true)
    {
        BudgetsLine::where('budget_id', $this->id)->delete();
        parent::delete($do_log);
    }

    public function company() {
        return $this->hasOne(Company::class, 'id', 'company_id');
    }
    public function state() {
        return $this->hasOne(State::class, 'id', 'state_id');
    }
    public function thirdparty() {
        return $this->hasOne(Thirdparty::class, 'id', 'thirdparty_id');
    }
    public function budgets_lines() {
        return $this->hasMany(BudgetsLine::class, 'budget_id', 'id');
    }
}
