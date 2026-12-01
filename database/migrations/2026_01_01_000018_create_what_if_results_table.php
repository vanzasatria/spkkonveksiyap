<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('what_if_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('simulation_id')->constrained('what_if_simulations')->cascadeOnDelete();
            $table->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();
            $table->decimal('original_score', 10, 6)->default(0);
            $table->decimal('simulated_score', 10, 6)->default(0);
            $table->unsignedInteger('original_rank')->default(1);
            $table->unsignedInteger('simulated_rank')->default(1);
            $table->integer('rank_change')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('what_if_results');
    }
};
