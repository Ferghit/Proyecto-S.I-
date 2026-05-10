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
        Schema::table('videojuegos', function (Blueprint $table) {
            if (!Schema::hasColumn('videojuegos', 'stock')) {
                $table->integer('stock')->default(0);
            }
            if (!Schema::hasColumn('videojuegos', 'consola')) {
                $table->string('consola')->nullable(); // PS5, Xbox, PC, etc.
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('videojuegos', function (Blueprint $table) {
            $table->dropColumn(['stock', 'consola']);
        });
    }
};
