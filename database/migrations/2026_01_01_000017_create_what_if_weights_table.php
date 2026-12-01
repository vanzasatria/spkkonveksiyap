<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('what_if_weights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('simulation_id')->constrained('what_if_simulations')->cascadeOnDelete();
            $table->foreignId('criteria_id')->constrained('criteria')->cascadeOnDelete();
            $table->decimal('simulated_weight', 10, 6)->default(0);
            $table->timestamps();

            $table->unique(['simulation_id', 'criteria_id'], 'whatif_weight_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('what_if_weights');
    }
};
