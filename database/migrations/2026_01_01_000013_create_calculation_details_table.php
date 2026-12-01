<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calculation_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calculation_result_id')->constrained('calculation_results')->cascadeOnDelete();
            $table->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();
            $table->foreignId('criteria_id')->constrained('criteria')->cascadeOnDelete();
            $table->decimal('raw_value', 15, 2)->default(0);
            $table->decimal('normalized_value', 10, 6)->default(0);
            $table->decimal('weighted_value', 10, 6)->default(0);
            $table->timestamps();

            $table->index(['calculation_result_id', 'supplier_id'], 'calc_detail_res_sup_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calculation_details');
    }
};
