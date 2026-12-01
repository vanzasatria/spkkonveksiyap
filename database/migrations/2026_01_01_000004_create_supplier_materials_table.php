<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplier_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();
            $table->foreignId('material_id')->constrained('materials')->cascadeOnDelete();
            $table->string('specification')->nullable();
            $table->decimal('unit_price', 15, 2)->default(0);
            $table->decimal('min_order', 12, 2)->default(0);
            $table->decimal('stock_capacity', 12, 2)->default(0);
            $table->unsignedInteger('lead_time_days')->default(3);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['supplier_id', 'material_id', 'specification'], 'supplier_material_spec_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_materials');
    }
};
