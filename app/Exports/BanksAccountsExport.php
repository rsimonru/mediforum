<?php

namespace App\Exports;

use App\Classes\ExcelExport;
use App\Models\BanksAccount;

class BanksAccountsExport extends ExcelExport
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
            ['title' => __('admin.bank'), 'type' => 'string', 'width' => 30],
            ['title' => 'IBAN', 'type' => 'string', 'width' => 35],
            ['title' => __('generic.active'), 'type' => 'string', 'width' => 10],
            ['title' => __('generic.default'), 'type' => 'string', 'width' => 10],
            ['title' => __('generic.created'), 'type' => 'DD/MM/YYYY HH:MM', 'width' => 30],
        ];
    }
    public function map($record): array
    {
        return [
            $record->id,
            $record->name,
            $record->bank,
            $record->iban,
            ($record->active) ? __('generic.true') : __('generic.false'),
            ($record->default) ? __('generic.true') : __('generic.false'),
            $record->created_at->format('Y-m-d H:i:s'),
        ];
    }
    public function setQuery()
    {
        $this->query = BanksAccount::select('banks_accounts.*');
        $this->query = BanksAccount::dlApplyFilters($this->query, $this->filters);
    }
}
