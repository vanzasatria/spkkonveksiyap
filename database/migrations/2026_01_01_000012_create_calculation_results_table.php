<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calculation_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('ahp_period_id')->constrained('ahp_periods')->restrictOnDelete();
            $table->enum('method', ['AHP-TOPSIS', 'AHP-TOPSIS'])->default('AHP-TOPSIS');
            $table->decimal('ahp_cr_snapshot', 10, 6)->default(0);
            $table->json('weights_snapshot')->nullable();
            $table->boolean('is_simulation')->default(false);
            $table->timestamp('calculated_at')->nullable();
            $table->foreignId('calculated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calculation_results');
    }
};
