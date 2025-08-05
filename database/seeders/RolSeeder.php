<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insert([
            ['id' => 1, 'nombre' => 'Gestión de Ventas'],
            ['id' => 2, 'nombre' => 'Gestión de Reportes y estadisticas'],
            ['id' => 3, 'nombre' => 'Gestión de Usuarios'],
            ['id' => 4, 'nombre' => 'Gestión de Mascotas'],
            ['id' => 5, 'nombre' => 'Gestión de Inventario'],
        ]);
    }
}
