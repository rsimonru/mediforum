<?php

namespace App\Exports;

use App\Classes\ExcelExport;
use App\Models\Budget;

class BudgetsExport extends ExcelExport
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
            ['title' =>  __('sales.budget_number'), 'type' => 'string', 'width' => 15],
            ['title' => trans_choice('generic.customers', 1), 'type' => 'string', 'width' => 50],
            ['title' => __('generic.concept'), 'type' => 'string', 'width' => 50],
            ['title' => __('generic.amount'), 'type' => 'euro', 'width' => 15],
            ['title' => __('generic.state'), 'type' => 'string', 'width' => 10],
            ['title' => __('generic.approval_date'), 'type' => 'DD/MM/YYYY', 'width' => 20],
            ['title' => __('generic.created'), 'type' => 'DD/MM/YYYY HH:MM', 'width' => 30],
        ];
    }
    public function map($record): array
    {
        return [
            $record->id,
            $record->number,
            $record->thirdparty->legal_form,
            $record->budgets_lines->first()->description,
            $record->amount,
            $record->state->description,
            ($record->approved_date) ? $record->approved_date->format('Y-m-d') : '',
            $record->created_at->format('Y-m-d H:i:s'),
        ];
    }
    public function setQuery()
    {
        $this->query = Budget::select('budgets.*')
        ->selectRaw('sum(bl.amount) as amount')
        ->join('thirdparties as t', 't.id', 'budgets.thirdparty_id')
        ->leftJoin('budgets_lines as bl', 'bl.budget_id', 'budgets.id')
        ->groupBy('budgets.id')->with('thirdparty','budgets_lines');
        $this->query = Budget::dlApplyFilters($this->query, $this->filters);
    }
}
