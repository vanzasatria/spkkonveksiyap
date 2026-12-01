<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ahp_weights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ahp_period_id')->constrained('ahp_periods')->cascadeOnDelete();
            $table->foreignId('criteria_id')->constrained('criteria')->cascadeOnDelete();
            $table->decimal('normalized_avg', 10, 6)->default(0);
            $table->decimal('weight', 10, 6)->default(0);
            $table->decimal('lambda_contribution', 10, 6)->default(0);
            $table->timestamps();

            $table->unique(['ahp_period_id', 'criteria_id'], 'ahp_weight_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ahp_weights');
    }
};
