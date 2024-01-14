<?php

namespace App\Exports;

use App\Classes\ExcelExport;
use App\Models\Company;

class CompaniesExport extends ExcelExport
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
            ['title' => __('generic.name'), 'type' => 'string', 'width' => 50],
            ['title' => __('generic.legal_form'), 'type' => 'string', 'width' => 50],
            ['title' => __('generic.vat'), 'type' => 'string', 'width' => 15],
            ['title' => __('generic.address'), 'type' => 'string', 'width' => 50],
            ['title' => __('generic.town'), 'type' => 'string', 'width' => 25],
            ['title' => __('generic.province'), 'type' => 'string', 'width' => 15],
            ['title' => __('generic.zip'), 'type' => 'string', 'width' => 15],
            ['title' => __('generic.email'), 'type' => 'string', 'width' => 50],
            ['title' => __('generic.phone'), 'type' => 'string', 'width' => 10],
            ['title' => __('generic.created'), 'type' => 'DD/MM/YYYY HH:MM', 'width' => 30],
        ];
    }
    public function map($record): array
    {
        return [
            $record->id,
            $record->name,
            $record->legal_form,
            $record->vat,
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
        $this->query = Company::select('companies.*');
        $this->query = Company::dlApplyFilters($this->query, $this->filters);
    }
}
