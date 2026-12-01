<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplier_rankings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calculation_result_id')->constrained('calculation_results')->cascadeOnDelete();
            $table->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();
            $table->decimal('final_score', 10, 6)->default(0);
            $table->unsignedInteger('rank')->default(1);
            $table->decimal('distance_from_best', 10, 6)->default(0);
            $table->timestamps();

            $table->unique(['calculation_result_id', 'supplier_id'], 'ranking_res_sup_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_rankings');
    }
};
