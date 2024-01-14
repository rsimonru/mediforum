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
        Schema::create('employees_payrolls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id');
            $table->foreign('employee_id')->references('id')->on('employees');
            $table->integer('fiscal_year');
            $table->smallInteger('month');
            $table->decimal('salary', 8, 2)->default(0);
            $table->decimal('social_security', 8, 2)->default(0);
            $table->decimal('supplies', 8, 2)->default(0);
            $table->timestamps();
            $table->softDeletes()->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees_payrolls');
    }
};
