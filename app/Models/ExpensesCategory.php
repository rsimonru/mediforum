<?php

namespace App\Models;

use App\Traits\HasTranslations;
use App\Traits\WithExtensions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExpensesCategory extends Model
{
    use HasFactory;
    use SoftDeletes;
    use WithExtensions;
    use HasTranslations;

    public $translatable = ['name'];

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

        $query = static::select('expenses_categories.*')
        ->when($model_id > 0, function ($query) use ($model_id) {
            return $query->where('expenses_categories.id', $model_id);
        })
        ;

        $query = static::dlApplyFilters($query, $filters);

        foreach ($sort as $key => $value) {
            $query->orderBy($key, $value);
        }

        return static::getModelData($query, $model_id, $records_in_page, $with);
    }

    private static function dlApplyFilters(
        $query,
        ?array $filters = []
    ) {

        $query->when(isset($filters['categories_ids']) && !empty($filters['categories_ids']), function($query) use ($filters) {
            $query->whereIn('expenses_categories.id', $filters['categories_ids']);
        })
        ;

        return $query;
    }

}
