<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitas', function (Blueprint $table) {
            $table->id();
            $table->text('pagina')->nullable();
            $table->bigInteger('conteo')->default(0);
            $table->timestamp('fecha')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitas');
    }
};
