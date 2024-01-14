<?php

namespace App\Exports;

use App\Classes\ExcelExport;
use App\Models\ExpensesBudget;

class ExpensesExport extends ExcelExport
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
            ['title' => __('generic.description'), 'type' => 'string', 'width' => 50],
            ['title' => trans_choice('expenses.categories', 1), 'type' => 'string', 'width' => 35],
            ['title' => trans_choice('generic.years', 1), 'type' => 'integer', 'width' => 15],
            ['title' => __('sales.base_amount'), 'type' => 'euro', 'width' => 15],
            ['title' => __('generic.created'), 'type' => 'DD/MM/YYYY HH:MM', 'width' => 30],
        ];
    }
    public function map($record): array
    {
        return [
            $record->id,
            $record->description,
            $record->category->name,
            $record->fiscal_year,
            $record->amount,
            $record->created_at->format('Y-m-d H:i:s'),
        ];
    }
    public function setQuery()
    {
        $this->query = ExpensesBudget::select('expenses_budgets.*')
        ->selectRaw('
            sum(e.amount) as amount
        ')
        ->leftJoin('expenses as e', 'e.budget_id', 'expenses_budgets.id')
        ->groupBy('expenses_budgets.id');
        $this->query = ExpensesBudget::dlApplyFilters($this->query, $this->filters)->with(['category']);
    }
}
