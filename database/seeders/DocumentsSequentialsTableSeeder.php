<?php

namespace Database\Seeders;

use App\Models\Budget;
use App\Models\Company;
use App\Models\DocumentsSequential;
use App\Models\SalesInvoice;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DocumentsSequentialsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        $records = [
            ["id" => 1, "created_at" => now(), "updated_at" => now(), 'company_id' => null, 'model' => 'App\Models\Customer',   'sequential' => 1, ],
            ["id" => 2, "created_at" => now(), "updated_at" => now(), 'company_id' => null, 'model' => 'App\Models\Supplier',   'sequential' => 1, ],
        ];

        $i = 2;
        $companies = Company::all();
        foreach ($companies as $company) {
            $i++;
            $records[] = [
                'id' => $i,
                'created_at' => now(),
                'updated_at' => now(),
                'company_id' => $company->id,
                'model' => SalesInvoice::class,
                'sequential' => 1,
            ];
            $i++;
            $records[] = [
                'id' => $i,
                'created_at' => now(),
                'updated_at' => now(),
                'company_id' => $company->id,
                'model' => Budget::class,
                'sequential' => 1,
            ];
        }

        DocumentsSequential::upsert($records, ['id'], ['company_id', 'model', 'sequential', 'created_at', 'updated_at']);

        Schema::enableForeignKeyConstraints();
    }
}
