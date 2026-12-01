<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('customer_name');
            $table->foreignId('material_id')->constrained('materials')->restrictOnDelete();
            $table->decimal('quantity', 12, 2);
            $table->string('unit', 30)->default('kg');
            $table->string('specification')->nullable();
            $table->date('deadline');
            $table->enum('status', ['belum_dihitung', 'menunggu_penilaian', 'rekomendasi_selesai', 'diputuskan'])->default('belum_dihitung')->index();
            $table->boolean('is_simulation')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
