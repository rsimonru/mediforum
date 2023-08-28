<?php

namespace Database\Seeders;

use App\Models\TaxType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class TaxTypesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        $records = [
            ["id" => 1, "created_at" => now(), "updated_at" => now(), 'type' => '21%', 'value' => 0.21, ],
            ["id" => 2, "created_at" => now(), "updated_at" => now(), 'type' => 'Exento', 'value' => 0, ],
        ];

        TaxType::upsert($records, ['id'], ['type', 'value', 'created_at', 'updated_at']);

        Schema::enableForeignKeyConstraints();
    }
}
