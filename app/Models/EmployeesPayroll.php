<?php

namespace App\Models;

use App\Traits\WithExtensions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeesPayroll extends Model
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
        $query = static::select('employees_payrolls.*')
        ->when($model_id > 0, function ($query) use ($model_id) {
            return $query->where('employees_payrolls.id', $model_id);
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

        $query->when(isset($filters['payrolls_ids']) && !empty($filters['payrolls_ids']), function($query) use ($filters) {
            $query->whereIn('employees_payrolls.id', $filters['payrolls_ids']);
        })
        ->when(isset($filters['employee_id']) && !empty($filters['employee_id']), function($query) use ($filters) {
            $query->where('employees_payrolls.employee_id', $filters['employee_id']);
        })
        ->when(isset($filters['fiscal_year']) && !empty($filters['fiscal_year']), function($query) use ($filters) {
            return $query->where('employees_payrolls.fiscal_year', $filters['fiscal_year']);
        })
        ;

        return $query;
    }
    public static function emtGetSummaryByYears(
        int $records_in_page = 0,
        array $sort = [],
        array $filters = []
    ) {
        $oQuery = static::selectRaw('
            employees_payrolls.fiscal_year,
            sum(employees_payrolls.salary) as total_salary,
            sum(employees_payrolls.social_security) as total_social_security,
            sum(employees_payrolls.supplies) as total_supplies
        ');
        $oQuery = static::dlApplyFilters($oQuery, $filters);

        foreach ($sort as $key => $value) {
            $oQuery->orderBy($key, $value);
        }

        $oQuery->groupBy('employees_payrolls.fiscal_year');

        return static::getModelData($oQuery, 0, $records_in_page, [], 'page', 'fiscal_year');
    }

    public function save(array $options = array(), $do_log = true)
    {
        parent::save($options, $do_log);
    }

    public function employee() {
        return $this->hasOne(Employee::class, 'id', 'employee_id');
    }
}
