<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            if (Schema::hasColumn('pedidos', 'videojuego_id')) {
                $table->dropConstrainedForeignId('videojuego_id');
            }

            if (!Schema::hasColumn('pedidos', 'numero_orden')) {
                $table->string('numero_orden')->unique()->nullable()->after('id');
            }

            if (!Schema::hasColumn('pedidos', 'subtotal')) {
                $table->decimal('subtotal', 8, 2)->default(0)->after('total');
            }

            if (!Schema::hasColumn('pedidos', 'igv')) {
                $table->decimal('igv', 8, 2)->default(0)->after('subtotal');
            }

            if (!Schema::hasColumn('pedidos', 'metodo_pago')) {
                $table->string('metodo_pago')->nullable()->after('igv');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            if (Schema::hasColumn('pedidos', 'numero_orden')) {
                $table->dropUnique(['numero_orden']);
                $table->dropColumn('numero_orden');
            }

            $table->dropColumn(['subtotal', 'igv', 'metodo_pago']);

            if (!Schema::hasColumn('pedidos', 'videojuego_id')) {
                $table->foreignId('videojuego_id')->constrained()->onDelete('cascade');
            }
        });
    }
};
