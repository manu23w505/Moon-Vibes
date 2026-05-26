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
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('disco', 50);
            $table->string('artista', 50);
            $table->string('genero', 50);
            $table->decimal('precio', 8, 2);
            $table->string('tipo', 50);
            $table->date('fecha_lanzamiento');
            $table->integer('stock');
            $table->date('fecha_ingreso_registro');
            $table->date('fecha_ultima_modificacion');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
