<?php

namespace App\Exports;

use App\Classes\ExcelExport;
use App\Models\Proposal;

class ProposalsExport extends ExcelExport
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
            ['title' =>  __('sales.proposal_number'), 'type' => 'string', 'width' => 15],
            ['title' => trans_choice('generic.customers', 1), 'type' => 'string', 'width' => 50],
            ['title' => __('generic.concept'), 'type' => 'string', 'width' => 50],
            ['title' => __('generic.amount'), 'type' => 'euro', 'width' => 15],
            ['title' => __('generic.state'), 'type' => 'string', 'width' => 10],
            ['title' => __('generic.approval_date'), 'type' => 'DD/MM/YYYY', 'width' => 20],
            ['title' => __('sales.notice_date'), 'type' => 'DD/MM/YYYY', 'width' => 20],
            ['title' => __('generic.created'), 'type' => 'DD/MM/YYYY HH:MM', 'width' => 30],
        ];
    }
    public function map($record): array
    {
        return [
            $record->id,
            $record->number,
            $record->thirdparty->legal_form,
            $record->proposals_lines->first()->description,
            $record->amount,
            $record->state->description,
            ($record->approved_date) ? $record->approved_date->format('Y-m-d') : '',
            ($record->notice_date) ? $record->notice_date->format('Y-m-d') : '',
            $record->created_at->format('Y-m-d H:i:s'),
        ];
    }
    public function setQuery()
    {
        $this->query = Proposal::select('proposals.*')
        ->selectRaw('sum(bl.amount) as amount')
        ->join('thirdparties as t', 't.id', 'proposals.thirdparty_id')
        ->leftJoin('proposals_lines as bl', 'bl.proposal_id', 'proposals.id')
        ->groupBy('proposals.id')->with('thirdparty','proposals_lines');
        $this->query = Proposal::dlApplyFilters($this->query, $this->filters);
    }
}
