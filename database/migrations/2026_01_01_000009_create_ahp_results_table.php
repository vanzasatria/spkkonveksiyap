<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ahp_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ahp_period_id')->unique()->constrained('ahp_periods')->cascadeOnDelete();
            $table->decimal('lambda_max', 10, 6)->default(0);
            $table->decimal('ci', 10, 6)->default(0);
            $table->decimal('ri', 10, 4)->default(1.1200);
            $table->decimal('cr', 10, 6)->default(0);
            $table->boolean('is_consistent')->default(false);
            $table->timestamp('calculated_at')->nullable();
            $table->foreignId('calculated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ahp_results');
    }
};
