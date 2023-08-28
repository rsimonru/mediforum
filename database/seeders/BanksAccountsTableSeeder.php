<?php

namespace Database\Seeders;

use App\Models\BanksAccount;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class BanksAccountsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        $records = [
            ["id" => 1, "created_at" => now(), "updated_at" => now(), 'company_id' => 1, 'name' => 'Deustche Bank', 'bank' => 'Deustche Bank', 'iban' => 'ES4200190030654010238212',
                'address' => 'Paseo de la Castellana nº 18, 28046 Madrid', 'active' => 1, 'default' => 1, ],
            ["id" => 2, "created_at" => now(), "updated_at" => now(), 'company_id' => 2, 'name' => 'Deustche Bank', 'bank' => 'Deustche Bank', 'iban' => 'ES5600190030694010292860',
                'address' => 'Paseo de la Castellana nº 18, 28046 Madrid', 'active' => 1, 'default' => 1, ],
            ["id" => 3, "created_at" => now(), "updated_at" => now(), 'company_id' => 3, 'name' => 'Bankinter', 'bank' => 'Bankinter', 'iban' => 'ES0501280034110100050397',
                'address' => '', 'active' => 1, 'default' => 1, ],
            ["id" => 4, "created_at" => now(), "updated_at" => now(), 'company_id' => 4, 'name' => 'Añadir', 'bank' => '', 'iban' => '',
                'address' => '', 'active' => 1, 'default' => 1, ],
            ["id" => 5, "created_at" => now(), "updated_at" => now(), 'company_id' => 5, 'name' => 'Bankinter', 'bank' => 'Bankinter', 'iban' => 'ES0501280034110100050397',
                'address' => 'C/ José Ortega y Gasset 40, 28006 Madrid', 'active' => 1, 'default' => 1, ],
        ];

        BanksAccount::upsert($records, ['id'], ['company_id', 'name', 'bank', 'iban', 'address', 'active', 'default', 'created_at', 'updated_at']);

        Schema::enableForeignKeyConstraints();
    }
}
