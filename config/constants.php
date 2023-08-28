<?php

return [
	'levels' => [
		"basic" => 1,
		"collaborator" => 2,
		"employee" => 3,
		"responsable" => 4,
		"administrator" => 5,
		"superadmin" => 6,
	],
	'pagination' => [
		'DEFAULT_PAGE_RECORDS' => 150,
		'LIMIT_PAGE_RECORDS' => 1000
	],
    'months' => [
        1 => "Enero", 2 => "Febrero", 3 => "Marzo", 4 => "Abril", 5 => "Mayo", 6 => "Junio",
        7 => "Julio", 8 => "Agosto", 9 => "Septiembre", 10 => "Octubre", 11 => "Noviembre", 12 => "Diciembre",
    ],
    'states' => [
        'paid' => 1,
        'pending' => 2,
        'open' => 3,
        'closed' => 4,
        'cancelled' => 5,
        'active' => 6,
        'inactive' => 7,
        'approved' => 8,
        'sent' => 9,
    ],
    'date_type' => [
		'insert_at' => 'Fecha alta',
		'customer_date' => 'Fecha cliente',
		'expiration_date' => 'Fecha vencimiento',
		'delivery_date' => 'Fecha entrega',
		'last_login' => 'Última conexión',
	],
];
