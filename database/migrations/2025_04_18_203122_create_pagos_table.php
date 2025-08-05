<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nota_venta_id')->nullable()->constrained('notas_venta')->onDelete('set null');
            $table->foreignId('orden_servicio_id')->nullable()->constrained('orden_servicio')->onDelete('set null');
            $table->timestamp('fechapago');
            $table->string('estado')->nullable();
            $table->string('tipopago', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
