<?php

namespace App\Exports;

use App\Classes\ExcelExport;
use App\Models\User;

class UsersExport extends ExcelExport
{
    public function __construct($filters)
    {
        $this->jobLimit = 15000;
        parent::__construct($filters);
    }
    public function headings(): array
    {
        return [
            ['title' => 'id', 'type' => 'integer', 'width' => 15],
            ['title' => 'Email', 'type' => 'string', 'width' => 50],
            ['title' => __('generic.name'), 'type' => 'string', 'width' => 15],
            ['title' => __('generic.phone'), 'type' => 'string', 'width' => 25],
            ['title' => 'Rol', 'type' => 'string', 'width' => 25],
            ['title' => 'Ultimo acceso', 'type' => 'string', 'width' => 25],
            ['title' => 'Creado', 'type' => 'string', 'width' => 25],
        ];
    }
    public function map($record): array
    {
        $rol = '';
        foreach ($record->roles as $user_rol) {
            $rol .= $user_rol->description . ',';
        }
        return [
            $record->id,
            $record->email,
            $record->name,
            $record->phone,
            $rol,
            $record->last_login ? $record->last_login->format('d-m-Y H:i') : 'Sin acceso',
            $record->created_at->format('d-m-Y H:i'),
        ];
    }
    public function setQuery()
    {
        $this->query = User::select('users.*')
        ->join('levels as l', 'l.id', 'users.level_id');
        $this->query = User::dlApplyFilters($this->query, $this->filters);
    }
}
