<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\WithExtensions;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProposalsLine extends Model
{
    use HasFactory;
    use WithExtensions;
    use SoftDeletes;

    /**
     * Get proposals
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

        $oQuery = static::select('proposals_lines.*')
        ->when($model_id>0, function($query) use ($model_id) {
            return $query->where('proposals_lines.id', $model_id);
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
            return $query->whereIn('proposals_lines.id', $filters['line_ids']);
        })
        ->when(isset($filters['proposal_id']) && !empty($filters['proposal_id']), function($query) use ($filters) {
            return $query->where('proposals_lines.proposal_id', $filters['proposal_id']);
        });

        return $oQuery;
    }

    public function proposal() {
        return $this->hasOne(Proposal::class, 'id', 'proposal_id');
    }
}
