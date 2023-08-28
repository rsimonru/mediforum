<?php
// El primer array son los valores por defecto de los filtros.
// El segundo array de cada filtro es la definición que usa la clase para grabar el filtro y pintar las etiquetas
return [
	'users' => [
		[
			"sort" => "id",
			"order" => "desc",
			"iPerPage" => config('constants.pagination.DEFAULT_PAGE_RECORDS'),
			"name" => "",
			"email" => "",
			"active" => [],
		],
		[
			"name" => ["text", null, "Nombre"],
			"email" => ["text", null, "Mail"],
			"active" => ["array", "Select:users_active", "Usuarios activos"],
		]
	],
	'treasury_liquidations' => [
		[
			"sort" => "id",
			"order" => "desc",
			"iPerPage" => config('constants.pagination.DEFAULT_PAGE_RECORDS'),
            "date" => ['created_at', now()->addYears(-1)->format('Y-m-d'), now()->format('Y-m-d')], // date_type,from_date, to_date
			"types_ids" => [],
            "states_ids" => [1,2],
		],
		[
            "date" => ["date", null, "Fecha"],
			"types_ids" => ["array", "Select:treasury_liquidations_types", "Tipo"],
            "states_ids" => ["array", "Select:states", "Estado"],
		]
	],
];
