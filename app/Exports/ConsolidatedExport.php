<?php

namespace App\Exports;

use App\Classes\ExcelExport;
use App\Models\Company;

class ConsolidatedExport extends ExcelExport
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
            ['title' => __('generic.name'), 'type' => 'string', 'width' => 25],
            ['title' => trans_choice('sales.objectives',1), 'type' => 'euro', 'width' => 15],
            ['title' => __('sales.total_forecast'), 'type' => 'euro', 'width' => 15],
            ['title' => __('staff.payrolls_total'), 'type' => 'euro', 'width' => 15],
            ['title' => __('expenses.miscellaneous_expenses'), 'type' => 'euro', 'width' => 15],
            ['title' => __('expenses.expenses_total'), 'type' => 'euro', 'width' => 15],
            ['title' => __('generic.result'), 'type' => 'euro', 'width' => 15],
        ];
    }
    public function map($record): array
    {
        return [
            $record->id,
            $record->legal_form,
            $record->total_objectives,
            $record->total_projects,
            $record->total_payrolls,
            $record->total_miscellaneous_expenses,
            $record->total_miscellaneous_expenses + $record->total_payrolls,
            $record->total_projects - ($record->total_miscellaneous_expenses + $record->total_payrolls),
        ];
    }
    public function setQuery()
    {
        $this->filters['company_id'] = null;
        $this->query = Company::where('company_id', session('company')->id);
    }
}
