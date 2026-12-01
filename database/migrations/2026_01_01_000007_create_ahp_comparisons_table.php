<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ahp_comparisons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ahp_period_id')->constrained('ahp_periods')->cascadeOnDelete();
            $table->foreignId('criteria_i_id')->constrained('criteria')->cascadeOnDelete();
            $table->foreignId('criteria_j_id')->constrained('criteria')->cascadeOnDelete();
            $table->decimal('value', 10, 4)->default(1.0000);
            $table->timestamps();

            $table->unique(['ahp_period_id', 'criteria_i_id', 'criteria_j_id'], 'ahp_comp_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ahp_comparisons');
    }
};
