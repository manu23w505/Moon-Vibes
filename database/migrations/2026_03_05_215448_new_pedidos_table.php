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
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formatos_id')
            ->constrained('formatos');
            $table->foreignId('usuarios_id')
            ->constrained('usuarios');
            $table->foreignId('productos_id')
            ->constrained('productos');
            $table->string('artista', 50);
            $table->string('genero', 50);
            $table->decimal('precio', 8, 2);
            $table->foreignId('estados_id')
            ->constrained('estados');
            $table->string('notas', 255);
            $table->date('fecha_pedido');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
