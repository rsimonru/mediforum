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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id');
            $table->foreign('company_id')->references('id')->on('companies');
            $table->string('name', 200);
            $table->string('surname', 100)->nullable();
            $table->string('address', 200)->nullable();
            $table->string('town', 75)->nullable();
            $table->string('province', 45)->nullable();
            $table->string('zip', 25)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('phone', 25)->nullable();
            $table->string('vat', 45);
            $table->string('ss_number', 45);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->mediumText('observations')->nullable();
            $table->timestamps();
            $table->softDeletes()->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
