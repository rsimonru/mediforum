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
        Schema::create('thirdparties', function (Blueprint $table) {
            $table->id();
            $table->string('customer_number', 25);
            $table->string('supplier_number', 25);
            $table->integer('customers_sequential')->nullable();
            $table->integer('suppliers_sequential')->nullable();
            $table->string('legal_form', 75);
            $table->string('vat', 45);
            $table->tinyInteger('foreign')->default(0);
            $table->string('contact', 75)->nullable();
            $table->string('address', 200)->nullable();
            $table->string('town', 75)->nullable();
            $table->string('province', 45)->nullable();
            $table->string('zip', 25)->nullable();
            $table->string('phone', 25)->nullable();
            $table->string('mobile', 25)->nullable();
            $table->string('email', 200)->nullable();
            $table->mediumText('invoice_email')->nullable();
            $table->mediumText('observations')->nullable();
            $table->tinyInteger('is_customer')->nullable();
            $table->tinyInteger('is_supplier')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('thirdparties');
    }
};
