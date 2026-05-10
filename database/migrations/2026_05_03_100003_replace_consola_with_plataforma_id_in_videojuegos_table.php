<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('videojuegos', function (Blueprint $table) {
            if (!Schema::hasColumn('videojuegos', 'plataforma_id')) {
                $table->foreignId('plataforma_id')->nullable()->constrained('plataformas')->nullOnDelete();
            }

            if (Schema::hasColumn('videojuegos', 'consola')) {
                $table->dropColumn('consola');
            }
        });
    }

    public function down(): void
    {
        Schema::table('videojuegos', function (Blueprint $table) {
            if (Schema::hasColumn('videojuegos', 'plataforma_id')) {
                $table->dropConstrainedForeignId('plataforma_id');
            }

            if (!Schema::hasColumn('videojuegos', 'consola')) {
                $table->string('consola')->nullable();
            }
        });
    }
};
