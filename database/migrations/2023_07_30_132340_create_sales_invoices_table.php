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
        Schema::create('sales_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id');
            $table->foreignId('thirdparty_id');
            $table->integer('fiscal_year');
            $table->integer('sequential')->nullable();
            $table->string('number', 25);
            $table->date('invoice_date');
            $table->date('sent_date')->nullable();
            $table->date('paid_date')->nullable();
            $table->foreignId('state_id');

            $table->string('vat', 25);
            $table->string('legal_form', 255)->nullable();
            $table->string('recipient')->nullable();
            $table->string('reference', 100)->nullable();
            $table->string('address', 100);
            $table->string('zip', 15);
            $table->string('town', 100);
            $table->string('province', 75);
            $table->foreignId('country_id');
            $table->string('phone', 25)->nullable();
            $table->mediumText('email')->nullable();

            $table->foreignId('bank_account_id')->nullable();
            $table->mediumText('observations')->nullable();
            $table->mediumText('internal_note')->nullable();
            $table->foreignId('assigned_to')->nullable();

            $table->json('verifactu_data')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('thirdparty_id')
                ->references('id')
                ->on('thirdparties');

            $table->foreign('company_id')
                ->references('id')
                ->on('companies');

            $table->foreign('state_id')
                ->references('id')
                ->on('states');

            $table->foreign('bank_account_id')
                ->references('id')
                ->on('banks_accounts');

            $table->foreign('assigned_to')
                ->references('id')
                ->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_invoices');
    }
};
