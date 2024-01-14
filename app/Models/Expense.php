<?php

namespace App\Models;

use App\Traits\WithExtensions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{
    use HasFactory;
    use SoftDeletes;
    use WithExtensions;

    protected $casts = [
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
        array $with = []
    ) {
        $query = static::select('expenses.*')
        ->when($model_id > 0, function ($query) use ($model_id) {
            return $query->where('expenses.id', $model_id);
        })
        ;

        $query = static::dlApplyFilters($query, $filters);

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
            $query->whereIn('expenses.id', $filters['expenses_ids']);
        })
        ->when(isset($filters['budget_id']) && !empty($filters['budget_id']), function($query) use ($filters) {
            $query->where('expenses.budget_id', $filters['budget_id']);
        })
        ->when(isset($filters['month']) && !empty($filters['month']), function($query) use ($filters) {
            return $query->where('expenses.month', $filters['month']);
        })
        ->when(isset($filters['date']) && !empty($filters['date']), function ($query) use ($filters) {
            return $query->whereBetween('expenses.' . $filters['date'][0], [$filters['date'][1], $filters['date'][2]]);
        });

        return $query;
    }

    public function budget() {
        return $this->hasOne(ExpensesBudget::class, 'id', 'budget_id');
    }
}
