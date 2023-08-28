<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\WithExtensions;
use Illuminate\Database\Eloquent\SoftDeletes;

class BudgetsLine extends Model
{
    use HasFactory;
    use WithExtensions;
    use SoftDeletes;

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
        array $with = []
    ) {

        $oQuery = static::select('budgets_lines.*')
        ->when($model_id>0, function($query) use ($model_id) {
            return $query->where('budgets_lines.id', $model_id);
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

        $oQuery->when(isset($filters['line_ids']) && !empty($filters['line_ids']), function($query) use ($filters) {
            return $query->whereIn('budgets_lines.id', $filters['line_ids']);
        })
        ->when(isset($filters['budget_id']) && !empty($filters['budget_id']), function($query) use ($filters) {
            return $query->where('budgets_lines.budget_id', $filters['budget_id']);
        });

        return $oQuery;
    }

    public function budget() {
        return $this->hasOne(Budget::class, 'id', 'budget_id');
    }
}
