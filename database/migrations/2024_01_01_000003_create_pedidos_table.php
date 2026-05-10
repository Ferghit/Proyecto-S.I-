<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('videojuego_id')->constrained()->onDelete('cascade');
            $table->decimal('total', 8, 2);
            $table->string('nombres');
            $table->string('email');
            $table->string('direccion');
            $table->string('ciudad');
            $table->string('pais');
            $table->string('codigo_postal');
            $table->string('titular_tarjeta');
            $table->string('numero_tarjeta_mask'); // solo últimos 4 dígitos
            $table->string('estado')->default('completado'); // completado, pendiente, cancelado
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
