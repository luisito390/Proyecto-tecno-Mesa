<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalles_ajuste', function (Blueprint $table) {
            $table->foreignId('ajuste_id')->constrained('ajustes_inventario')->onDelete('cascade');
            $table->foreignId('producto_id')->constrained('productos_almacen')->onDelete('cascade');
            $table->integer('cantidad');
            $table->primary(['ajuste_id', 'producto_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalles_ajuste');
    }
};
