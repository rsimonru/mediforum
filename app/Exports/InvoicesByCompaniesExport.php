<?php

namespace App\Exports;

use App\Classes\ExcelExport;
use App\Models\SalesInvoice;

class InvoicesByCompaniesExport extends ExcelExport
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
            ['title' => __('sales.base_amount'), 'type' => 'euro', 'width' => 15],
            ['title' => __('sales.taxes_amount'), 'type' => 'euro', 'width' => 15],
            ['title' => __('sales.total_invoiced'), 'type' => 'euro', 'width' => 15],
            ['title' => __('sales.total_charged'), 'type' => 'euro', 'width' => 15],
            ['title' => __('sales.total_forecast'), 'type' => 'euro', 'width' => 15],
            ['title' => trans_choice('sales.objectives',1), 'type' => 'euro', 'width' => 15],
        ];
    }
    public function map($record): array
    {
        return [
            $record->id,
            $record->legal_form,
            $record->base_line,
            $record->tax_line,
            $record->total_line,
            $record->total_paid,
            $record->total_months,
            $record->total_objective,
        ];
    }
    public function setQuery()
    {
        $this->filters['company_id'] = null;
        $this->query = SalesInvoice::where('company_id', session('company')->id);
    }
}
