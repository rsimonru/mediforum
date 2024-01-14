<?php

namespace App\Exports;

use App\Classes\ExcelExport;
use App\Models\Employee;

class EmployeesExport extends ExcelExport
{
    public function __construct($filters)
    {
        $this->jobLimit = 15000;
        parent::__construct($filters);
    }
    public function headings(): array
    {
        return [
            ['title' => 'id', 'type' => 'integer', 'width' => 10],
            ['title' => trans_choice('staff.departments', 1), 'type' => 'string', 'width' => 25],
            ['title' => __('generic.name'), 'type' => 'string', 'width' => 25],
            ['title' => __('generic.surname'), 'type' => 'string', 'width' => 40],
            ['title' => __('generic.address'), 'type' => 'string', 'width' => 40],
            ['title' => __('generic.town'), 'type' => 'string', 'width' => 35],
            ['title' => __('generic.province'), 'type' => 'string', 'width' => 25],
            ['title' => __('generic.zip'), 'type' => 'string', 'width' => 12],
            ['title' => __('generic.email'), 'type' => 'string', 'width' => 30],
            ['title' => __('generic.phone'), 'type' => 'string', 'width' => 12],
            ['title' => __('generic.created'), 'type' => 'DD/MM/YYYY HH:MM', 'width' => 30],
        ];
    }
    public function map($record): array
    {
        return [
            $record->id,
            $record->department->name,
            $record->name,
            $record->surname,
            $record->address,
            $record->town,
            $record->province,
            $record->zip,
            $record->email,
            $record->phone,
            $record->created_at->format('Y-m-d H:i:s'),
        ];
    }
    public function setQuery()
    {
        $this->query = Employee::select('employees.*')
        ->leftJoin('employees_payrolls as pr', 'pr.employee_id', 'employees.id');
        $this->query = Employee::dlApplyFilters($this->query, $this->filters)->with('department')
            ->groupBy('employees.id');
    }
}
