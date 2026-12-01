
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('supplier_rankings', function (Blueprint $table) {
            $table->decimal('d_plus', 15, 8)->default(0)->after('final_score');
            $table->decimal('d_minus', 15, 8)->default(0)->after('d_plus');
        });
    }

    public function down(): void
    {
        Schema::table('supplier_rankings', function (Blueprint $table) {
            $table->dropColumn(['d_plus', 'd_minus']);
        });
    }
};
