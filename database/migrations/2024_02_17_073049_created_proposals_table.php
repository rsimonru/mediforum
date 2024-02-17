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
        Schema::create('proposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id');
            $table->foreignId('thirdparty_id');
            $table->date('approved_date')->nullable();
            $table->date('notice_date')->nullable();
            $table->integer('fiscal_year');
            $table->integer('sequential')->nullable();
            $table->string('number', 25);
            $table->foreignId('state_id');
            $table->foreignId('assigned_to')->nullable();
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
        Schema::dropIfExists('proposals');
    }
};
