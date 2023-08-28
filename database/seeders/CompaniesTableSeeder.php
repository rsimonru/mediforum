<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class CompaniesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        $records = [
            ["id" => 1, "created_at" => now(), "updated_at" => now(), 'code' => 'MF', 'name' => 'Mediforum', 'legal_form' => 'Mediforum, S.L.', 'vat' => 'B82540543', 'email' => '', 'active' => 1,
                'address' => 'C/ Ferrocarril 18 - 1º', 'town' => 'Madrid', 'province' => 'Madrid', 'zip' => '28045', 'country_id' => 212, 'web_url' => 'http://mediforum.es', 'fiscal_year' => now()->year ],
            ["id" => 2, "created_at" => now(), "updated_at" => now(), 'code' => 'BL', 'name' => 'Blansa', 'legal_form' => 'Blansa Comunicación, S.L.', 'vat' => 'B87670220', 'email' => '', 'active' => 1,
                'address' => 'C/ Ciudad Real 34, esc 6ª - 4º E', 'town' => 'Madrid', 'province' => 'Madrid', 'zip' => '28045', 'country_id' => 212, 'web_url' => 'http://mediforum.es', 'fiscal_year' => now()->year ],
            ["id" => 3, "created_at" => now(), "updated_at" => now(), 'code' => 'ES', 'name' => 'Estetic', 'legal_form' => 'Estetic Comunicación, S.L.', 'vat' => 'B88571823', 'email' => '', 'active' => 1,
                'address' => 'C/ Ferrocarril 18 - 1º', 'town' => 'Madrid', 'province' => 'Madrid', 'zip' => '28045', 'country_id' => 212, 'web_url' => 'http://mediforum.es', 'fiscal_year' => now()->year ],
            ["id" => 4, "created_at" => now(), "updated_at" => now(), 'code' => 'SH', 'name' => 'Social Health', 'legal_form' => 'Social Health, S.L.U.', 'vat' => 'B87779641', 'email' => '', 'active' => 1,
                'address' => 'C/ Ferrocarril 18 - 1º', 'town' => 'Madrid', 'province' => 'Madrid', 'zip' => '28045', 'country_id' => 212, 'web_url' => 'http://mediforum.es', 'fiscal_year' => now()->year ],
            ["id" => 5, "created_at" => now(), "updated_at" => now(), 'code' => 'PL', 'name' => 'Pluvia', 'legal_form' => 'Pluvia Communication, S.L.U.', 'vat' => 'B88571823', 'email' => '', 'active' => 1,
                'address' => 'C/ Ferrocarril 18 - 1º', 'town' => 'Madrid', 'province' => 'Madrid', 'zip' => '28045', 'country_id' => 212, 'web_url' => 'http://mediforum.es', 'fiscal_year' => now()->year ],

        ];

        Company::upsert($records, ['id'], ['code', 'name', 'legal_form', 'vat', 'email', 'address', 'town', 'province', 'zip', 'country_id', 'web_url', 'phone', 'fiscal_year', 'active', 'created_at', 'updated_at']);

        Schema::enableForeignKeyConstraints();
    }
}
