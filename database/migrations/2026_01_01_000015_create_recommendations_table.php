<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calculation_result_id')->unique()->constrained('calculation_results')->cascadeOnDelete();
            $table->foreignId('recommended_supplier_id')->constrained('suppliers')->restrictOnDelete();
            $table->text('notes')->nullable();
            $table->enum('status', ['belum_disimpan', 'disimpan', 'diputuskan'])->default('belum_disimpan');
            $table->foreignId('decided_supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->timestamp('decided_at')->nullable();
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recommendations');
    }
};
