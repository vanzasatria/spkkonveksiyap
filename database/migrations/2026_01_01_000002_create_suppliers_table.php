<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name');
            $table->text('address')->nullable();
            $table->string('city', 100)->index();
            $table->string('province', 100)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('email')->nullable();
            $table->string('contact_person')->nullable();
            $table->enum('status', ['aktual', 'kandidat', 'tidak_aktif'])->default('kandidat')->index();
            $table->enum('verification_status', ['terverifikasi', 'belum_diverifikasi'])->default('belum_diverifikasi')->index();
            $table->text('notes')->nullable();
            $table->boolean('is_simulation')->default(false)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
