<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuario_rol_permiso', function (Blueprint $table) {
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
            $table->foreignId('rol_id');
            $table->foreignId('permiso_id');

            $table->foreign(['rol_id', 'permiso_id'])->references(['role_id', 'permiso_id'])->on('roles_permisos')->onDelete('cascade');

            $table->primary(['usuario_id', 'rol_id', 'permiso_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuario_rol_permiso');
    }
};
