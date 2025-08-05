<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalles_venta', function (Blueprint $table) {
            $table->foreignId('nota_venta_id')->constrained('notas_venta')->onDelete('cascade');
            $table->foreignId('producto_id')->constrained('productos_almacen')->onDelete('cascade');
            $table->integer('cantidad');
            $table->decimal('total', 10, 2);
            $table->primary(['nota_venta_id', 'producto_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalles_venta');
    }
};
