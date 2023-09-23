SET FOREIGN_KEY_CHECKS = 0;

truncate mediforum.`thirdparties`;
INSERT INTO `mediforum`.`thirdparties` (`id`, `number`, `legal_form`, `vat`, `contact`, `address`, `town`, `province`, `zip`, `phone`, `mobile`, `email`, `invoice_email`, `observations`, `is_customer`, `created_at`, `updated_at`)
SELECT `id`, `numero`, `empresa`, trim(replace(replace(`cif`,'-',''),' ', '')),  `contacto`, `direccion`, `poblacion`, `provincia`, `postal`, `fijo`, `movil`, `mail`, '', `observaciones`, 1, now(), now()
FROM `mediforumold`.`clientes`;

-- Objetivos ------------------------------------------------
-- Mediforum
INSERT INTO `mediforum`.`objectives` (`company_id`, fiscal_year, amount, `created_at`, `updated_at`)
SELECT 1, ano, objetivo, now(), now() FROM `mediforumold`.`objetivo`;
-- Blansa
INSERT INTO `mediforum`.`objectives` (`company_id`, fiscal_year, amount, `created_at`, `updated_at`)
SELECT 2, ano, objetivo, now(), now() FROM `mediforumold`.`objetivoB`;
-- Estetic
INSERT INTO `mediforum`.`objectives` (`company_id`, fiscal_year, amount, `created_at`, `updated_at`)
SELECT 3, ano, objetivo, now(), now() FROM `mediforumold`.`objetivoE`;
-- Social Health
INSERT INTO `mediforum`.`objectives` (`company_id`, fiscal_year, amount, `created_at`, `updated_at`)
SELECT 4, ano, objetivo, now(), now() FROM `mediforumold`.`objetivoS`;
-- Pluvia
INSERT INTO `mediforum`.`objectives` (`company_id`, fiscal_year, amount, `created_at`, `updated_at`)
SELECT 5, ano, objetivo, now(), now() FROM `mediforumold`.`objetivoT`;

-- Productos ------------------------------------------------
-- Mediforum
INSERT INTO `mediforum`.`products` (`company_id`, `description`, fiscal_year, `created_at`, `updated_at`)
SELECT 1, articulo, ano, now(), now() FROM `mediforumold`.`articulos`;
-- Estetic
INSERT INTO `mediforum`.`products` (`company_id`, `description`, fiscal_year, `created_at`, `updated_at`)
SELECT 3, articulo, ano, now(), now() FROM `mediforumold`.`articuloE`;
-- Social Health
INSERT INTO `mediforum`.`products` (`company_id`, `description`, fiscal_year, `created_at`, `updated_at`)
SELECT 4, articulo, ano, now(), now() FROM `mediforumold`.`articulosS`;
-- Pluvia
INSERT INTO `mediforum`.`products` (`company_id`, `description`, fiscal_year, `created_at`, `updated_at`)
SELECT 5, articulo, 2023, now(), now() FROM `mediforumold`.`articuloT`;

-- Proyectos / Servicios ------------------------------------------------
-- Mediforum
INSERT INTO `mediforum`.`projects` (`company_id`, `product_id`, `thirdparty_id`, `name`, `description`, fiscal_year, `reference`, month_values,
	`created_at`, `updated_at`)
SELECT 1, p1.id, t.id, articulo, concepto, ano, pedido, json_object(1, json_object('ref', '', 'amount',p.enero), 2, json_object('ref', '', 'amount',p.febrero), 3, json_object('ref', '', 'amount',p.marzo),
    4, json_object('ref', '', 'amount',p.abril), 5, json_object('ref', '', 'amount',p.mayo), 6, json_object('ref', '', 'amount',p.junio),
	7, json_object('ref', '', 'amount',p.julio), 8, json_object('ref', '', 'amount',p.agosto), 9, json_object('ref', '', 'amount',p.septiembre),
    10, json_object('ref', '', 'amount',p.octubre), 11, json_object('ref', '', 'amount',p.noviembre), 12, json_object('ref', '', 'amount',p.diciembre)),
	now(), now()
FROM `mediforumold`.`producto` p
left join `mediforum`.`products` p1 on p1.description=p.articulo and p1.company_id=1
left join `mediforum`.`thirdparties` t on t.legal_form=p.empresa;
-- Estetic
INSERT INTO `mediforum`.`projects` (`company_id`, `product_id`, `thirdparty_id`, `name`, `description`, fiscal_year, `reference`, month_values,
	`created_at`, `updated_at`)
SELECT 3, p1.id, t.id, articulo, concepto, ano, pedido, json_object(1, json_object('ref', '', 'amount',p.enero), 2, json_object('ref', '', 'amount',p.febrero), 3, json_object('ref', '', 'amount',p.marzo),
    4, json_object('ref', '', 'amount',p.abril), 5, json_object('ref', '', 'amount',p.mayo), 6, json_object('ref', '', 'amount',p.junio),
	7, json_object('ref', '', 'amount',p.julio), 8, json_object('ref', '', 'amount',p.agosto), 9, json_object('ref', '', 'amount',p.septiembre),
    10, json_object('ref', '', 'amount',p.octubre), 11, json_object('ref', '', 'amount',p.noviembre), 12, json_object('ref', '', 'amount',p.diciembre)),
	now(), now()
FROM `mediforumold`.`productoE` p
left join `mediforum`.`products` p1 on p1.description=p.articulo and p1.company_id=3
left join `mediforum`.`thirdparties` t on t.legal_form=p.empresa;
-- Social Health
INSERT INTO `mediforum`.`projects` (`company_id`, `product_id`, `thirdparty_id`, `name`, `description`, fiscal_year, `reference`, month_values,
	`created_at`, `updated_at`)
SELECT 4, p1.id, t.id, articulo, concepto, ano, pedido, json_object(1, json_object('ref', '', 'amount',p.enero), 2, json_object('ref', '', 'amount',p.febrero), 3, json_object('ref', '', 'amount',p.marzo),
    4, json_object('ref', '', 'amount',p.abril), 5, json_object('ref', '', 'amount',p.mayo), 6, json_object('ref', '', 'amount',p.junio),
	7, json_object('ref', '', 'amount',p.julio), 8, json_object('ref', '', 'amount',p.agosto), 9, json_object('ref', '', 'amount',p.septiembre),
    10, json_object('ref', '', 'amount',p.octubre), 11, json_object('ref', '', 'amount',p.noviembre), 12, json_object('ref', '', 'amount',p.diciembre)),
	now(), now()
FROM `mediforumold`.`productoS` p
left join `mediforum`.`products` p1 on p1.description=p.articulo and p1.company_id=4
left join `mediforum`.`thirdparties` t on t.legal_form=p.empresa;
-- Pluvia
INSERT INTO `mediforum`.`projects` (`company_id`, `product_id`, `thirdparty_id`, `name`, `description`, fiscal_year, `reference`, month_values,
	`created_at`, `updated_at`)
SELECT 5, p1.id, t.id, articulo, concepto, ano, pedido, json_object(1, json_object('ref', '', 'amount',p.enero), 2, json_object('ref', '', 'amount',p.febrero), 3, json_object('ref', '', 'amount',p.marzo),
    4, json_object('ref', '', 'amount',p.abril), 5, json_object('ref', '', 'amount',p.mayo), 6, json_object('ref', '', 'amount',p.junio),
	7, json_object('ref', '', 'amount',p.julio), 8, json_object('ref', '', 'amount',p.agosto), 9, json_object('ref', '', 'amount',p.septiembre),
    10, json_object('ref', '', 'amount',p.octubre), 11, json_object('ref', '', 'amount',p.noviembre), 12, json_object('ref', '', 'amount',p.diciembre)),
	now(), now()
FROM `mediforumold`.`productoT` p
left join `mediforum`.`products` p1 on p1.description=p.articulo and p1.company_id=5
left join `mediforum`.`thirdparties` t on t.legal_form=p.empresa;

-- Facturas ------------------------------------------------
-- Mediforum
INSERT INTO `mediforum`.`sales_invoices` (`company_id`, `thirdparty_id`, `fiscal_year`, `number`, `invoice_date`, `sent_date`, `paid_date`,
`state_id`, `vat`, `legal_form`, `recipient`, `reference`, `address`, `zip`, `town`, `province`, `country_id`, `phone`, `email`, `bank_account_id`,
`observations`, `internal_note`, `created_at`, `updated_at`)
SELECT 1, c.id, f.ano, f.id_factura, f.fecha_factura, if(f.enviado='S', f.fecha_factura, null), if(DAYNAME(f.fecha_cobro) is null, null, f.fecha_cobro ),
if(f.estado='p', 2, 1), trim(replace(replace(`cif`,'-',''),' ', '')), c.empresa, c.contacto, f.pedido, c.direccion, substring(c.postal,1,15), c.poblacion, c.provincia, 212, c.fijo, c.mail, null,
concat(f.articulo, ' ', f.mes), null, f.fecha_factura, f.fecha_factura
FROM `mediforumold`.`factura` f
INNER JOIN mediforumold.clientes c ON c.empresa=f.empresa
order by f.fecha_factura;

INSERT INTO `mediforum`.`sales_invoices_products` (`sinvoice_id`, `project_id`, `month`, `description`, units, discount_type, discountp, discounti,
	base_unit, base_result, base_line, tax_type, tax_unit, tax_line, total_line, `created_at`, `updated_at`)
SELECT f2.id, pj.id, getMonth(f.mes), f.concepto, 1, 'P', 0, 0,
	replace(f.importe,',','.'), replace(f.importe,',','.'), replace(f.importe,',','.'), replace(f.iva,'%','')/100, f.importe_iva, f.importe_iva, f.total_importe, f.fecha_factura, f.fecha_factura
FROM `mediforumold`.`factura` f
inner join `mediforum`.`sales_invoices` f2 on f.id_factura=f2.number and f2.company_id=1
left join `mediforum`.`products` p on f.articulo=p.description and p.company_id=f2.company_id and f2.fiscal_year=f.ano and f.articulo<>''
left join `mediforum`.`projects` pj on pj.product_id=p.id
order by f.fecha_factura;

-- Blansa
INSERT INTO `mediforum`.`sales_invoices` (`company_id`, `thirdparty_id`, `fiscal_year`, `number`, `invoice_date`, `sent_date`, `paid_date`,
`state_id`, `vat`, `legal_form`, `recipient`, `reference`, `address`, `zip`, `town`, `province`, `country_id`, `phone`, `email`, `bank_account_id`,
`observations`, `internal_note`, `created_at`, `updated_at`)
SELECT 2, c.id, f.ano, f.id_factura, f.fecha_factura, null, if(DAYNAME(f.fecha_cobro) is null, null, f.fecha_cobro ),
if(f.estado='p', 2, 1), trim(replace(replace(`cif`,'-',''),' ', '')), c.empresa, c.contacto, f.pedido, c.direccion, substring(c.postal,1,15), c.poblacion, c.provincia, 212, c.fijo, c.mail, null,
null, null, f.fecha_factura, f.fecha_factura
FROM `mediforumold`.`facturaB` f
INNER JOIN mediforumold.clientes c ON c.empresa=f.empresa
order by f.fecha_factura;

INSERT INTO `mediforum`.`sales_invoices_products` (`sinvoice_id`, `project_id`, `month`, `description`, units, discount_type, discountp, discounti,
	base_unit, base_result, base_line, tax_type, tax_unit, tax_line, total_line, `created_at`, `updated_at`)
SELECT f2.id, null, 0, f.concepto, 1, 'P', 0, 0,
	replace(f.importe,',','.'), replace(f.importe,',','.'), replace(f.importe,',','.'), replace(f.iva,'%','')/100, f.importe_iva, f.importe_iva, f.total_importe, f.fecha_factura, f.fecha_factura
FROM `mediforumold`.`facturaB` f
inner join `mediforum`.`sales_invoices` f2 on f.id_factura=f2.number and f2.company_id=2
order by f.fecha_factura;

-- Estetic
INSERT INTO `mediforum`.`sales_invoices` (`company_id`, `thirdparty_id`, `fiscal_year`, `number`, `invoice_date`, `sent_date`, `paid_date`,
`state_id`, `vat`, `legal_form`, `recipient`, `reference`, `address`, `zip`, `town`, `province`, `country_id`, `phone`, `email`, `bank_account_id`,
`observations`, `internal_note`, `created_at`, `updated_at`)
SELECT 3, c.id, f.ano, f.id_factura, f.fecha_factura, null, if(DAYNAME(f.fecha_cobro) is null, null, f.fecha_cobro ),
if(f.estado='p', 2, 1), trim(replace(replace(`cif`,'-',''),' ', '')), c.empresa, c.contacto, f.pedido, c.direccion, substring(c.postal,1,15), c.poblacion, c.provincia, 212, c.fijo, c.mail, null,
null, null, f.fecha_factura, f.fecha_factura
FROM `mediforumold`.`facturaE` f
INNER JOIN mediforumold.clientes c ON c.empresa=f.empresa
order by f.fecha_factura;

INSERT INTO `mediforum`.`sales_invoices_products` (`sinvoice_id`, `project_id`, `month`, `description`, units, discount_type, discountp, discounti,
	base_unit, base_result, base_line, tax_type, tax_unit, tax_line, total_line, `created_at`, `updated_at`)
SELECT f2.id, pj.id, getMonth(f.mes), f.concepto, 1, 'P', 0, 0,
	replace(f.importe,',','.'), replace(f.importe,',','.'), replace(f.importe,',','.'), replace(f.iva,'%','')/100, f.importe_iva, f.importe_iva, f.total_importe, f.fecha_factura, f.fecha_factura
FROM `mediforumold`.`facturaE` f
inner join `mediforum`.`sales_invoices` f2 on f.id_factura=f2.number and f2.company_id=3
left join `mediforum`.`products` p on f.articulo=p.description and p.company_id=f2.company_id and f2.fiscal_year=f.ano and f.articulo<>''
left join `mediforum`.`projects` pj on pj.product_id=p.id
order by f.fecha_factura;

-- Social Health
INSERT INTO `mediforum`.`sales_invoices` (`company_id`, `thirdparty_id`, `fiscal_year`, `number`, `invoice_date`, `sent_date`, `paid_date`,
`state_id`, `vat`, `legal_form`, `recipient`, `reference`, `address`, `zip`, `town`, `province`, `country_id`, `phone`, `email`, `bank_account_id`,
`observations`, `internal_note`, `created_at`, `updated_at`)
SELECT 4, c.id, f.ano, f.id_factura, f.fecha_factura, null, if(DAYNAME(f.fecha_cobro) is null, null, f.fecha_cobro ),
if(f.estado='p', 2, 1), trim(replace(replace(`cif`,'-',''),' ', '')), c.empresa, c.contacto, f.pedido, c.direccion, substring(c.postal,1,15), c.poblacion, c.provincia, 212, c.fijo, c.mail, null,
null, null, f.fecha_factura, f.fecha_factura
FROM `mediforumold`.`facturaS` f
INNER JOIN mediforumold.clientes c ON c.empresa=f.empresa
order by f.fecha_factura;

INSERT INTO `mediforum`.`sales_invoices_products` (`sinvoice_id`, `project_id`, `month`, `description`, units, discount_type, discountp, discounti,
	base_unit, base_result, base_line, tax_type, tax_unit, tax_line, total_line, `created_at`, `updated_at`)
SELECT f2.id, pj.id, getMonth(f.mes), f.concepto, 1, 'P', 0, 0,
	replace(f.importe,',','.'), replace(f.importe,',','.'), replace(f.importe,',','.'), replace(f.iva,'%','')/100, f.importe_iva, f.importe_iva, f.total_importe, f.fecha_factura, f.fecha_factura
FROM `mediforumold`.`facturaS` f
inner join `mediforum`.`sales_invoices` f2 on f.id_factura=f2.number and f2.company_id=4
left join `mediforum`.`products` p on f.articulo=p.description and p.company_id=f2.company_id and f2.fiscal_year=f.ano and f.articulo<>''
left join `mediforum`.`projects` pj on pj.product_id=p.id
order by f.fecha_factura;

-- Pluvia
INSERT INTO `mediforum`.`sales_invoices` (`company_id`, `thirdparty_id`, `fiscal_year`, `number`, `invoice_date`, `sent_date`, `paid_date`,
`state_id`, `vat`, `legal_form`, `recipient`, `reference`, `address`, `zip`, `town`, `province`, `country_id`, `phone`, `email`, `bank_account_id`,
`observations`, `internal_note`, `created_at`, `updated_at`)
SELECT 5, c.id, f.ano, f.id_factura, f.fecha_factura, null, if(DAYNAME(f.fecha_cobro) is null, null, f.fecha_cobro ),
if(f.estado='p', 2, 1), trim(replace(replace(`cif`,'-',''),' ', '')), c.empresa, c.contacto, f.pedido, c.direccion, substring(c.postal,1,15), c.poblacion, c.provincia, 212, c.fijo, c.mail, null,
null, null, f.fecha_factura, f.fecha_factura
FROM `mediforumold`.`facturaT` f
INNER JOIN mediforumold.clientes c ON c.empresa=f.empresa
order by f.fecha_factura;

INSERT INTO `mediforum`.`sales_invoices_products` (`sinvoice_id`, `project_id`, `month`, `description`, units, discount_type, discountp, discounti,
	base_unit, base_result, base_line, tax_type, tax_unit, tax_line, total_line, `created_at`, `updated_at`)
SELECT f2.id, pj.id, getMonth(f.mes), f.concepto, 1, 'P', 0, 0,
	replace(f.importe,',','.'), replace(f.importe,',','.'), replace(f.importe,',','.'), replace(f.iva,'%','')/100, f.importe_iva, f.importe_iva, f.total_importe, f.fecha_factura, f.fecha_factura
FROM `mediforumold`.`facturaT` f
inner join `mediforum`.`sales_invoices` f2 on f.id_factura=f2.number and f2.company_id=5
left join `mediforum`.`products` p on f.articulo=p.description and p.company_id=f2.company_id and f2.fiscal_year=f.ano and f.articulo<>''
left join `mediforum`.`projects` pj on pj.product_id=p.id
order by f.fecha_factura;

-- Presupuestos ------------------------------------------------
-- Mediforum
INSERT INTO `mediforum`.`budgets` (`company_id`, `thirdparty_id`, `fiscal_year`, `number`, `approved_date`, `state_id`, `created_at`, `updated_at`)
SELECT 1, c.id, p.ano, p.id_presupuesto, if(DAYNAME(p.fecha_aprobacion) is null, null, p.fecha_aprobacion ), if(p.estado_presupuesto='p', 2, 8), p.fecha_presupuesto, p.fecha_presupuesto
FROM `mediforumold`.`presupuesto` p
left JOIN mediforumold.clientes c ON c.empresa=p.empresa
order by p.fecha_presupuesto;

INSERT INTO `mediforum`.`budgets_lines` (`budget_id`, `description`, amount, `created_at`, `updated_at`)
SELECT p2.id, p.concepto_presupuesto, REGEXP_SUBSTR(replace(p.importe_presupuesto,',','.'),"[0-9]+"), p.fecha_presupuesto, p.fecha_presupuesto
FROM `mediforumold`.`presupuesto` p
inner join `mediforum`.`budgets` p2 on p.id_presupuesto=p2.number and p2.company_id=1
order by p.fecha_presupuesto;

-- Blansa
INSERT INTO `mediforum`.`budgets` (`company_id`, `thirdparty_id`, `fiscal_year`, `number`, `approved_date`, `state_id`, `created_at`, `updated_at`)
SELECT 2, c.id, p.ano, p.id_presupuesto, if(DAYNAME(p.fecha_aprobacion) is null, null, p.fecha_aprobacion ), if(p.estado_presupuesto='p', 2, 8), p.fecha_presupuesto, p.fecha_presupuesto
FROM `mediforumold`.`presupuestoB` p
left JOIN mediforumold.clientes c ON c.empresa=p.empresa
order by p.fecha_presupuesto;

INSERT INTO `mediforum`.`budgets_lines` (`budget_id`, `description`, amount, `created_at`, `updated_at`)
SELECT p2.id, p.concepto_presupuesto, REGEXP_SUBSTR(replace(p.importe_presupuesto,',','.'),"[0-9]+"), p.fecha_presupuesto, p.fecha_presupuesto
FROM `mediforumold`.`presupuestoB` p
inner join `mediforum`.`budgets` p2 on p.id_presupuesto=p2.number and p2.company_id=2
order by p.fecha_presupuesto;

-- Estetic
INSERT INTO `mediforum`.`budgets` (`company_id`, `thirdparty_id`, `fiscal_year`, `number`, `approved_date`, `state_id`, `created_at`, `updated_at`)
SELECT 3, c.id, p.ano, p.id_presupuesto, if(DAYNAME(p.fecha_aprobacion) is null, null, p.fecha_aprobacion ), if(p.estado_presupuesto='p', 2, 8), p.fecha_presupuesto, p.fecha_presupuesto
FROM `mediforumold`.`presupuestoE` p
left JOIN mediforumold.clientes c ON c.empresa=p.empresa
order by p.fecha_presupuesto;

INSERT INTO `mediforum`.`budgets_lines` (`budget_id`, `description`, amount, `created_at`, `updated_at`)
SELECT p2.id, p.concepto_presupuesto, REGEXP_SUBSTR(replace(p.importe_presupuesto,',','.'),"[0-9]+"), p.fecha_presupuesto, p.fecha_presupuesto
FROM `mediforumold`.`presupuestoE` p
inner join `mediforum`.`budgets` p2 on p.id_presupuesto=p2.number and p2.company_id=3
order by p.fecha_presupuesto;

-- Social Health
INSERT INTO `mediforum`.`budgets` (`company_id`, `thirdparty_id`, `fiscal_year`, `number`, `approved_date`, `state_id`, `created_at`, `updated_at`)
SELECT 4, c.id, p.ano, p.id_presupuesto, if(DAYNAME(p.fecha_aprobacion) is null, null, p.fecha_aprobacion ), if(p.estado_presupuesto='p', 2, 8), p.fecha_presupuesto, p.fecha_presupuesto
FROM `mediforumold`.`presupuestoS` p
left JOIN mediforumold.clientes c ON c.empresa=p.empresa
order by p.fecha_presupuesto;

INSERT INTO `mediforum`.`budgets_lines` (`budget_id`, `description`, amount, `created_at`, `updated_at`)
SELECT p2.id, p.concepto_presupuesto, REGEXP_SUBSTR(replace(p.importe_presupuesto,',','.'),"[0-9]+"), p.fecha_presupuesto, p.fecha_presupuesto
FROM `mediforumold`.`presupuestoS` p
inner join `mediforum`.`budgets` p2 on p.id_presupuesto=p2.number and p2.company_id=4
order by p.fecha_presupuesto;

-- Pluvia
INSERT INTO `mediforum`.`budgets` (`company_id`, `thirdparty_id`, `fiscal_year`, `number`, `approved_date`, `state_id`, `created_at`, `updated_at`)
SELECT 5, c.id, p.ano, p.id_presupuesto, if(DAYNAME(p.fecha_aprobacion) is null, null, p.fecha_aprobacion ), if(p.estado_presupuesto='p', 2, 8), p.fecha_presupuesto, p.fecha_presupuesto
FROM `mediforumold`.`presupuestoT` p
left JOIN mediforumold.clientes c ON c.empresa=p.empresa
order by p.fecha_presupuesto;

INSERT INTO `mediforum`.`budgets_lines` (`budget_id`, `description`, amount, `created_at`, `updated_at`)
SELECT p2.id, '', REGEXP_SUBSTR(replace(p.importe_presupuesto,',','.'),"[0-9]+"), p.fecha_presupuesto, p.fecha_presupuesto
FROM `mediforumold`.`presupuestoT` p
inner join `mediforum`.`budgets` p2 on p.id_presupuesto=p2.number and p2.company_id=5
order by p.fecha_presupuesto;

SET FOREIGN_KEY_CHECKS = 1;

update `mediforum`.tmp_contacts set vat=replace(vat, 'ESA,' 'A');
update `mediforum`.tmp_contacts set vat=replace(vat, 'ESB', 'B');

update `mediforum`.thirdparties t
inner join `mediforum`.tmp_contacts c on c.vat =  t.vat
set t.invoice_email = c.email;

update `mediforum`.sales_invoices si
inner join `mediforum`.thirdparties t on t.id=si.thirdparty_id
set si.email = t.invoice_email;

update `mediforum`.sales_invoices
set number=concat(substring(number, -4), '-', LPAD(substring(number, 1, length(number)-4), 4, '0'));
update `mediforum`.budgets
set number=concat(substring(number, -4), '-', LPAD(substring(number, 1, length(number)-4), 4, '0') );
