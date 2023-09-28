<?php

namespace App\Models;

use App\Traits\WithExtensions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Objective extends Model
{
    use HasFactory;
    use SoftDeletes;
    use WithExtensions;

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

        $query = static::select('objectives.*')
        ->when($model_id > 0, function ($query) use ($model_id) {
            return $query->where('objectives.id', $model_id);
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

        $query->when(isset($filters['objective_ids']) && !empty($filters['objective_ids']), function($query) use ($filters) {
            $query->whereIn('objectives.id', $filters['objective_ids']);
        })
        ->when(isset($filters['company_id']) && !empty($filters['company_id']), function($query) use ($filters) {
            return $query->where('objectives.company_id', $filters['company_id']);
        })
        ->when(isset($filters['fiscal_year']) && !empty($filters['fiscal_year']), function($query) use ($filters) {
            return $query->where('objectives.fiscal_year', $filters['fiscal_year']);
        })
        ;

        return $query;
    }
    public static function emtGetSummary(
        ?array $filters = []
    ) {
        $oQuery = static::selectRaw('
            count(objectives.company_id) as companies,
            sum(objectives.amount) as total_amount
        ');
        $oQuery = static::dlApplyFilters($oQuery, $filters);

        return $oQuery->get()->first();
    }

    public function company() {
        return $this->hasOne(Company::class, 'id', 'company_id');
    }

}
