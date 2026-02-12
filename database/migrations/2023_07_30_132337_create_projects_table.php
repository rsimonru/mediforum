<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id');
            $table->foreignId('product_id')->nullable();
            $table->string('name', 200)->nullable();
            $table->foreignId('thirdparty_id');
            $table->mediumText('description')->nullable();
            $table->string('reference', 100)->nullable();
            $table->tinyInteger('reference_required')->default(0);
            $table->json('month_values');
            $table->integer('fiscal_year');
            $table->foreignId('bank_account_id')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('product_id')
                ->references('id')
                ->on('products');

            $table->foreign('thirdparty_id')
                ->references('id')
                ->on('thirdparties');

            $table->foreign('company_id')
                ->references('id')
                ->on('companies');

            $table->foreign('bank_account_id')
                ->references('id')
                ->on('banks_accounts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
