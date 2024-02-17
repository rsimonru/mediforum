<?php

namespace App\Models;

use App\Models\Scopes\CompanyScope;
use App\Traits\WithExtensions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use HasFactory;
    use SoftDeletes;
    use WithExtensions;

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'start_date' => 'date',
        'end_date' => 'date',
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
        $query = static::select('employees.*')
        ->selectRaw('
            sum(pr.salary) as total_salary,
            sum(pr.social_security) as total_social_security,
            sum(pr.supplies) as total_supplies
        ')
        ->leftJoin('employees_payrolls as pr', function ($join) {
            $join->on('pr.employee_id', 'employees.id')
                ->whereNull('pr.deleted_at');
        })
        ->when($model_id > 0, function ($query) use ($model_id) {
            return $query->where('employees.id', $model_id);
        })
        ;

        $query = static::dlApplyFilters($query, $filters);

        foreach ($sort as $key => $value) {
            $query->orderBy($key, $value);
        }

        $query->groupBy('employees.id');

        return static::getModelData($query, $model_id, $records_in_page, $with);
    }

    public static function dlApplyFilters(
        $query,
        ?array $filters = []
    ) {

        $query->when(isset($filters['employees_ids']) && !empty($filters['employees_ids']), function($query) use ($filters) {
            $query->whereIn('employees.id', $filters['employees_ids']);
        })
        ->when(isset($filters['company_id']) && !empty($filters['company_id']), function($query) use ($filters) {
            $query->where('employees.company_id', $filters['company_id']);
        })
        ->when(isset($filters['fiscal_year']) && !empty($filters['fiscal_year']), function($query) use ($filters) {
            return $query->where(function ($query) use ($filters){
                $query->where('pr.fiscal_year', $filters['fiscal_year'])
                    ->orWhereNull('pr.fiscal_year');
            });
        })
        ->when(isset($filters['search']) && !empty($filters['search']), function($query) use ($filters) {
            return $query->where(function ($query) use ($filters){
                $query->where('employees.name', 'like', '%'.$filters['search'].'%')
                ->orWhere('employees.surname', 'like', '%'.$filters['search'].'%')
                ->orWhere('employees.ss_number', 'like', '%'.$filters['search'].'%')
                ->orWhere('employees.vat', 'like', '%'.$filters['search'].'%');
            });
        })
        ;

        return $query;
    }
    public static function emtGetSummary(
        ?array $filters = [],
        $globalScope = true
    ) {
        $oQuery = static::selectRaw('
            count(distinct employees.id) as employees,
            sum(pr.salary) as total_salary,
            sum(pr.social_security) as total_social_security,
            sum(pr.supplies) as total_supplies
        ')
        ->leftJoin('employees_payrolls as pr', function ($join) {
            $join->on('pr.employee_id', 'employees.id')
                ->whereNull('pr.deleted_at');
        });
        if (!$globalScope) {
            $oQuery->withoutGlobalScope(CompanyScope::class);
        }
        $oQuery = static::dlApplyFilters($oQuery, $filters);

        return $oQuery->get()->first();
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
            sum(pr.salary) as salary,
            sum(pr.social_security) as social_security,
            sum(pr.supplies) as supplies
        ')
        ->join('companies as c', 'c.id', 'employees.company_id')
        ->leftJoin('employees_payrolls as pr', 'pr.employee_id', 'employees.id');
        if (!$globalScope) {
            $oQuery->withoutGlobalScope(CompanyScope::class);
        }
        $oQuery = static::dlApplyFilters($oQuery, $filters);

        foreach ($sort as $key => $value) {
            $oQuery->orderBy($key, $value);
        }

        $oQuery->groupBy('employees.company_id');

        return static::getModelData($oQuery, 0, $records_in_page);
    }
    public function save(array $options = array(), $do_log = true)
    {
        $is_new = empty($this->id) ? true : false;
        if ($is_new){
            $this->company_id = empty($this->company_id) ? session('company')->id : $this->company_id;
        }
        parent::save($options, $do_log);
    }
    public function delete($do_log = true)
    {
        EmployeesPayroll::where('employee_id', $this->id)->delete();
        parent::delete($do_log);
    }

    public function company() {
        return $this->hasOne(Company::class, 'id', 'company_id');
    }
    public function department() {
        return $this->hasOne(EmployeesDepartment::class, 'id', 'department_id');
    }
    public function employees_payrolls() {
        return $this->hasMany(EmployeesPayroll::class, 'employee_id', 'id');
    }
}
