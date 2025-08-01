<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Tambahkan kolom setelah 'stock'
            $table->unsignedInteger('pak_contains')->default(10)->after('stock');
            $table->unsignedInteger('karton_contains')->default(100)->after('pak_contains');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['pak_contains', 'karton_contains']);
        });
    }
};
