<?php

namespace App\Exports;

use App\Classes\ExcelExport;
use App\Models\SalesInvoice;

class SalesInvoicesExport extends ExcelExport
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
            ['title' =>  __('sales.invoice_number'), 'type' => 'string', 'width' => 15],
            ['title' => __('generic.invoice_date'), 'type' => 'DD/MM/YYYY', 'width' => 15],
            ['title' => __('generic.vat'), 'type' => 'string', 'width' => 15],
            ['title' => __('generic.name'), 'type' => 'string', 'width' => 50],
            ['title' => __('generic.address'), 'type' => 'string', 'width' => 50],
            ['title' => __('generic.town'), 'type' => 'string', 'width' => 25],
            ['title' => __('generic.province'), 'type' => 'string', 'width' => 15],
            ['title' => __('generic.zip'), 'type' => 'string', 'width' => 15],
            ['title' => __('generic.email'), 'type' => 'string', 'width' => 50],
            ['title' => __('generic.phone'), 'type' => 'string', 'width' => 10],
            ['title' => __('sales.reference'), 'type' => 'string', 'width' => 15],
            ['title' => __('generic.description'), 'type' => 'string', 'width' => 50],
            ['title' => __('sales.base_amount'), 'type' => 'euro', 'width' => 10],
            ['title' => __('sales.taxes_amount'), 'type' => 'euro', 'width' => 10],
            ['title' => __('sales.total_amount'), 'type' => 'euro', 'width' => 10],
            ['title' => __('generic.state'), 'type' => 'string', 'width' => 10],
            ['title' => __('generic.payment_date'), 'type' => 'DD/MM/YYYY', 'width' => 15],
            ['title' => __('generic.created'), 'type' => 'DD/MM/YYYY HH:MM', 'width' => 30],
        ];
    }
    public function map($record): array
    {
        return [
            $record->id,
            $record->number,
            ($record->invoice_date) ? $record->invoice_date->format('Y-m-d') : '',
            $record->vat,
            $record->legal_form,
            $record->address,
            $record->town,
            $record->province,
            $record->zip,
            $record->email,
            $record->phone,
            $record->reference,
            $record->description,
            $record->base_line,
            $record->tax_line,
            $record->total_line,
            $record->state->description,
            ($record->paid_date) ? $record->paid_date->format('Y-m-d') : '',
            $record->created_at->format('Y-m-d H:i:s'),
        ];
    }
    public function setQuery()
    {
        $this->query = SalesInvoice::select('sales_invoices.*')
        ->selectRaw('sum(sip.base_line) as base_line, sum(sip.tax_line) as tax_line, sum(sip.total_line) as total_line, min(sip.description) as description')
        ->leftJoin('sales_invoices_products as sip', 'sip.sinvoice_id', 'sales_invoices.id')
        ->groupBy('sales_invoices.id')->with('state');
        $this->query = SalesInvoice::dlApplyFilters($this->query, $this->filters);
    }
}
