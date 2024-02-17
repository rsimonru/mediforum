<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        $records = [
            ["id" => 1, "created_at" => now(), "updated_at" => now(), "name" => "INVOICES_CREATE",        "guard_name" => "web", "class" => "permission", "model" => null, "model_id" => null, "data" => null, "level" => 2,
                "description" => json_encode(["es" => "Facturas - Crear", "en"=> "Invoices - Create"]), ],
            ["id" => 2, "created_at" => now(), "updated_at" => now(), "name" => "INVOICES_UPDATE",        "guard_name" => "web", "class" => "permission", "model" => null, "model_id" => null, "data" => null, "level" => 2,
                "description" => json_encode(["es" => "Facturas - Modificar", "en"=> "Invoices - Update"]), ],
            ["id" => 9, "created_at" => now(), "updated_at" => now(), "name" => "INVOICES_DELETE",        "guard_name" => "web", "class" => "permission", "model" => null, "model_id" => null, "data" => null, "level" => 2,
                "description" => json_encode(["es" => "Facturas - Eliminar", "en"=> "Invoices - Delete"]), ],

            ["id" => 3, "created_at" => now(), "updated_at" => now(), "name" => "BUDGETS_CREATE",        "guard_name" => "web", "class" => "permission", "model" => null, "model_id" => null, "data" => null, "level" => 2,
                "description" => json_encode(["es" => "Presupuestos - Crear", "en"=> "Budgets - Create"]), ],
            ["id" => 4, "created_at" => now(), "updated_at" => now(), "name" => "BUDGETS_UPDATE",        "guard_name" => "web", "class" => "permission", "model" => null, "model_id" => null, "data" => null, "level" => 2,
                "description" => json_encode(["es" => "Presupuestos - Modificar", "en"=> "Budgets - Update"]), ],
            ["id" => 5, "created_at" => now(), "updated_at" => now(), "name" => "BUDGETS_DELETE",        "guard_name" => "web", "class" => "permission", "model" => null, "model_id" => null, "data" => null, "level" => 2,
                "description" => json_encode(["es" => "Presupuestos - Eliminar", "en"=> "Budgets - Delete"]), ],

            ["id" => 6, "created_at" => now(), "updated_at" => now(), "name" => "THIRDPARTIES_CREATE",        "guard_name" => "web", "class" => "permission", "model" => null, "model_id" => null, "data" => null, "level" => 2,
                "description" => json_encode(["es" => "Terceros - Crear", "en"=> "Thirdparties - Create"]), ],
            ["id" => 7, "created_at" => now(), "updated_at" => now(), "name" => "THIRDPARTIES_UPDATE",        "guard_name" => "web", "class" => "permission", "model" => null, "model_id" => null, "data" => null, "level" => 2,
                "description" => json_encode(["es" => "Terceros - Modificar", "en"=> "Thirdparties - Update"]), ],
            ["id" => 8, "created_at" => now(), "updated_at" => now(), "name" => "THIRDPARTIES_DELETE",        "guard_name" => "web", "class" => "permission", "model" => null, "model_id" => null, "data" => null, "level" => 2,
                "description" => json_encode(["es" => "Terceros - Eliminar", "en"=> "Thirdparties - Delete"]), ],

            ["id" => 10, "created_at" => now(), "updated_at" => now(), "name" => "SERVICES_CREATE",        "guard_name" => "web", "class" => "permission", "model" => null, "model_id" => null, "data" => null, "level" => 2,
                "description" => json_encode(["es" => "Servicios - Crear", "en"=> "Services - Create"]), ],
            ["id" => 11, "created_at" => now(), "updated_at" => now(), "name" => "SERVICES_UPDATE",        "guard_name" => "web", "class" => "permission", "model" => null, "model_id" => null, "data" => null, "level" => 2,
                "description" => json_encode(["es" => "Servicios - Modificar", "en"=> "Services - Update"]), ],
            ["id" => 12, "created_at" => now(), "updated_at" => now(), "name" => "SERVICES_DELETE",        "guard_name" => "web", "class" => "permission", "model" => null, "model_id" => null, "data" => null, "level" => 2,
                "description" => json_encode(["es" => "Servicios - Eliminar", "en"=> "Services - Delete"]), ],

            ["id" => 13, "created_at" => now(), "updated_at" => now(), "name" => "EMPLOYEES_CREATE",        "guard_name" => "web", "class" => "permission", "model" => null, "model_id" => null, "data" => null, "level" => 2,
                "description" => json_encode(["es" => "Empleados - Crear", "en"=> "Employees - Create"]), ],
            ["id" => 14, "created_at" => now(), "updated_at" => now(), "name" => "EMPLOYEES_UPDATE",        "guard_name" => "web", "class" => "permission", "model" => null, "model_id" => null, "data" => null, "level" => 2,
                "description" => json_encode(["es" => "Empleados - Modificar", "en"=> "Employees - Update"]), ],
            ["id" => 15, "created_at" => now(), "updated_at" => now(), "name" => "EMPLOYEES_DELETE",        "guard_name" => "web", "class" => "permission", "model" => null, "model_id" => null, "data" => null, "level" => 2,
                "description" => json_encode(["es" => "Empleados - Eliminar", "en"=> "Employees - Delete"]), ],

            ["id" => 16, "created_at" => now(), "updated_at" => now(), "name" => "EXPENSES_CREATE",        "guard_name" => "web", "class" => "permission", "model" => null, "model_id" => null, "data" => null, "level" => 2,
                "description" => json_encode(["es" => "Gastos - Crear", "en"=> "Expenses - Create"]), ],
            ["id" => 17, "created_at" => now(), "updated_at" => now(), "name" => "EXPENSES_UPDATE",        "guard_name" => "web", "class" => "permission", "model" => null, "model_id" => null, "data" => null, "level" => 2,
                "description" => json_encode(["es" => "Gastos - Modificar", "en"=> "Expenses - Update"]), ],
            ["id" => 18, "created_at" => now(), "updated_at" => now(), "name" => "EXPENSES_DELETE",        "guard_name" => "web", "class" => "permission", "model" => null, "model_id" => null, "data" => null, "level" => 2,
                "description" => json_encode(["es" => "Gastos - Eliminar", "en"=> "Expenses - Delete"]), ],

            ["id" => 19, "created_at" => now(), "updated_at" => now(), "name" => "PROPOSALS_CREATE",        "guard_name" => "web", "class" => "permission", "model" => null, "model_id" => null, "data" => null, "level" => 2,
                "description" => json_encode(["es" => "Propuestas - Crear", "en"=> "Proposals - Create"]), ],
            ["id" => 20, "created_at" => now(), "updated_at" => now(), "name" => "PROPOSALS_UPDATE",        "guard_name" => "web", "class" => "permission", "model" => null, "model_id" => null, "data" => null, "level" => 2,
                "description" => json_encode(["es" => "Propuestas - Modificar", "en"=> "Proposals - Update"]), ],
            ["id" => 21, "created_at" => now(), "updated_at" => now(), "name" => "PROPOSALS_DELETE",        "guard_name" => "web", "class" => "permission", "model" => null, "model_id" => null, "data" => null, "level" => 2,
                "description" => json_encode(["es" => "Propuestas - Eliminar", "en"=> "Proposals - Delete"]), ],
        ];

        $menus = Menu::all();
        foreach ($menus as $menu) {
            $records[] = [
                'id' => 1000+$menu->id,
                'created_at' => $menu->created_at,
                'updated_at' => $menu->updated_at,
                'name' => 'Menu '. $menu->description . ' ' .$menu->id,
                'guard_name' => 'web',
                'class' => 'model',
                'model' => Menu::class,
                'model_id' => $menu->id,
                'data' => null,
                'level' => $menu->level,
                'description' => json_encode($menu->getTranslations()['description']),
            ];
        }

        $result = Permission::upsert($records, ['id', 'name', 'guard_name'], ['description', 'class', 'model', 'model_id', 'data', 'level', 'created_at', 'updated_at']);

        Schema::enableForeignKeyConstraints();
    }
}
