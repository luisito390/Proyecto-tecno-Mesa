<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalles_servicio', function (Blueprint $table) {
            $table->foreignId('orden_servicio_id')->constrained('orden_servicio')->onDelete('cascade');
            $table->foreignId('servicio_id')->constrained('servicios')->onDelete('cascade');
            $table->primary(['orden_servicio_id', 'servicio_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalles_servicio');
    }
};
