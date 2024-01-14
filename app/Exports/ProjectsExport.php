<?php

namespace App\Exports;

use App\Classes\ExcelExport;
use App\Models\Project;

class ProjectsExport extends ExcelExport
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
            ['title' => __('generic.name'), 'type' => 'string', 'width' => 30],
            ['title' => trans_choice('sales.customers', 1), 'type' => 'string', 'width' => 30],
            ['title' => __('generic.description'), 'type' => 'string', 'width' => 50],
            ['title' => __('sales.reference'), 'type' => 'string', 'width' => 15],
            ['title' => trans_choice('generic.years', 1), 'type' => 'string', 'width' => 10],
            ['title' => __('generic.created'), 'type' => 'DD/MM/YYYY HH:MM', 'width' => 30],
        ];
    }
    public function map($record): array
    {
        return [
            $record->id,
            $record->name,
            $record->thirdparty->legal_form,
            $record->description,
            $record->reference,
            $record->fiscal_year,
            $record->created_at->format('Y-m-d H:i:s'),
        ];
    }
    public function setQuery()
    {
        $this->query = Project::select('projects.*')->with('thirdparty');
        $this->query = Project::dlApplyFilters($this->query, $this->filters);
    }
}
