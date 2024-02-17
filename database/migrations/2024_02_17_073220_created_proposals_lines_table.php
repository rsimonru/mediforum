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
        Schema::create('proposals_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proposal_id');
            $table->mediumText('description')->nullable();
            $table->decimal('amount', 14, 3)->nullable()->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('proposal_id')
                ->references('id')
                ->on('proposals');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proposals_lines');
    }
};
